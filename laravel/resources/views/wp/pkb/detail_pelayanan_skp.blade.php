@extends('layouts.homebsb')

@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0">
            <h1 class="font-20">Detail Permohonan</h1>
        </div>
    </div>
@endsection

@section('content')
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="body">
                    <h3 style="text-align: center; font-size: 25px; padding-bottom: 50px;">FORMULIR PERMOHONAN SKP
                        <br>
                        <span style="font-size: 19px; margin-top: 10px; display: inline-block;">BADAN PENDAPATAN DAERAH
                            PROVINSI DKI JAKARTA</span>
                    </h3>
                    <hr>
                    <div>
                        <div class="row">
                            <div class="col-sm-3">
                                <label>Tanggal Permohonan :</label>
                            </div>
                            <div class="col-sm-2">
                            {{$dataDetail->tglpermohonan}}
                            </div>
                            <div class="col-sm-3">
                                <label>Tanggal Update :</label>
                            </div>
                            <div class="col-sm-2">
                            {{$dataDetail->tglsubmit}}
                            </div>
                        </div>
                    </div>
                    <hr>
                    <h4>I. Identitas Wajib Pajak :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-10" style="margin-top: 9px;">
                            <tr>
                                <td>Jenis Wajib Pajak</td>
                                <td>        
                                    @if($dataDetail->jeniswp == 90008001)
                                    <div class="form-group">
                                        <div class="form-line">
                                            Orang Pribadi
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Nomor Induk Kependudukan (NIK)</label>
                                        <div class="form-line">
                                            {{ $dataDetail->niknpwp_wp }}
                                        </div>
                                    </div>
                                    @endif
                                    @if($dataDetail->jeniswp == 90008002)
                                    <div class="form-group">
                                        <div class="form-line">
                                            Badan
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Nomor Pokok Wajib Pajak (NPWP)</label>
                                        <div class="input-group">
                                            <div class="form-line">
                                                {{ $dataDetail->niknpwp_wp }}
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th width="150">Nama Wajib Pajak</th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->nama_wp }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th width="150">Alamat Wajib Pajak</th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->alamat_wp }}&nbsp;
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-4">
                                            Blok Wajib Pajak
                                            <div class="form-group">
                                                <div class="form-line">
                                                    {{ $dataDetail->blok_wp }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            RT
                                            <div class="form-group">
                                                <div class="form-line">
                                                    {{ $dataDetail->rt_wp }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            RW
                                            <div class="form-group">
                                                <div class="form-line">
                                                    {{ $dataDetail->rw_wp }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kelurahan<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->kelurahan_wp }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kecamatan<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->kecamatan_wp }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kota/Kab. Adm<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->kabkota_wp }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Provinsi<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->provinsi_wp }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th width="150">NOPOL</th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->nopol_wp }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th width="150">Masa Pajak</th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->masa_pajak_wp }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th width="150">Nomor Ponsel Wajib Pajak</th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->no_telp_wp }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th width="150">Email Wajib Pajak</th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->email_wp }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </div>
                    </div>

                    <h4>II. Identitas Kuasa / Pembeli Kendaraan :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-10" style="margin-top: 9px;">
                        @if($dataDetail->jeniskuasa)
                            <tr>
                                <td>Jenis Kuasa / Pembeli Kendaraan</td>
                                <td>        
                                    @if($dataDetail->jeniskuasa == 90008001)
                                    <div class="form-group">
                                        <div class="form-line">
                                            Orang Pribadi
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Nomor Induk Kependudukan (NIK) Kuasa / Pembeli Kendaraan</label>
                                        <div class="form-line">
                                            {{ $dataDetail->niknpwp_kuasa }}
                                        </div>
                                    </div>
                                    @endif
                                    @if($dataDetail->jeniskuasa == 90008002)
                                    <div class="form-group">
                                        <div class="form-line">
                                            Badan
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Nomor Pokok Wajib Pajak (NPWP) Kuasa / Pembeli Kendaraan</label>
                                        <div class="input-group">
                                            <div class="form-line">
                                                {{ $dataDetail->niknpwp_kuasa }}
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>Nama Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->nama_kuasa }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Alamat Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->alamat_kuasa }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-4">
                                            Blok Kuasa / Pembeli Kendaraan
                                            <div class="form-group">
                                                <div class="form-line">
                                                    {{ $dataDetail->blok_kuasa }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            RT Kuasa / Pembeli Kendaraan
                                            <div class="form-group">
                                                <div class="form-line">
                                                    {{ $dataDetail->rt_kuasa }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            RW Kuasa / Pembeli Kendaraan
                                            <div class="form-group">
                                                <div class="form-line">
                                                    {{ $dataDetail->rw_kuasa }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kelurahan Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->kelurahan_kuasa }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kecamatan Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->kecamatan_kuasa }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kota/Kab. Adm Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->kabkota_kuasa }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Provinsi Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->provinsi_kuasa }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Nomor Ponsel Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->no_telp_kuasa }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Email Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->email_kuasa }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @else
                        <tr>
                            <td>Jenis Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            -
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Nomor Induk Kependudukan (NIK) Kuasa / Pembeli Kendaraan</label>
                                        <div class="form-line">
                                            -
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Nomor Pokok Wajib Pajak (NPWP) Kuasa / Pembeli Kendaraan</label>
                                        <div class="input-group">
                                            <div class="form-line">
                                                -
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <tr>
                            <td>Nama Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            -
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Alamat Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            -
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-4">
                                            Blok Kuasa / Pembeli Kendaraan
                                            <div class="form-group">
                                                <div class="form-line">
                                                    -
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            RT Kuasa / Pembeli Kendaraan
                                            <div class="form-group">
                                                <div class="form-line">
                                                    -
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            RW Kuasa / Pembeli Kendaraan
                                            <div class="form-group">
                                                <div class="form-line">
                                                    -
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kelurahan Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            -
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kecamatan Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            -
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kota/Kab. Adm Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                           -
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Provinsi Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            -
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Nomor Ponsel Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            -
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Email Kuasa / Pembeli Kendaraan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            -
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endif
                        </div>
                    </div>


                    <h4>III. Data Pendukung</h4>


                    @foreach ($dataPelayanan as $pendukung)
                        <div class="row clearfix data-pendukung">
                            <div class="col-xs-12">
                                @if ($pendukung->filetype == 'pdf')
                                    <!-- <?php $src = url('images/pdf.png'); ?> -->
                                    <?php $src = $href = url('wp/pkb/download_dokumen_skp/' . $dataDetail->niknpwp_wp . 'depepe/' . preg_replace('/\s+|[,\/]/', '_',$pendukung->filelampiran)); ?>
                                @elseif($pendukung->filetype == 'xls' || $pendukung->filetype == 'xlsx')
                                    <!-- <?php $src = url('images/excel.png'); ?> -->
                                    <?php $src = $href = url('wp/pkb/download_dokumen_skp/' . $dataDetail->niknpwp_wp . 'depepe/' . preg_replace('/\s+|[,\/]/', '_',$pendukung->filelampiran)); ?>
                                @else
                                    <?php $src = $href = url('wp/pkb/download_dokumen_skp/' . $dataDetail->niknpwp_wp . 'depepe/' . preg_replace('/\s+|[,\/]/', '_',$pendukung->filelampiran)); ?>
                                @endif
                                Nama File : <span id="filename-dokumen-pendukung{{ $pendukung->dokumenid }}"><a
                                        href="{{ $href }}"
                                        target="_blank">{{ preg_replace('/\s+|[,\/]/', '_',$pendukung->filelampiran) }}</a></span>
                            </div>
                        </div>
                    @endforeach
                <hr>
                <a href="/wp/pkb" class="btn btn-lg bg-red waves-effect">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection
