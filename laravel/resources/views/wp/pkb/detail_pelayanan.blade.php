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
                    <h3 style="text-align: center; font-size: 25px; padding-bottom: 50px;">FORMULIR PERMOHONAN LAPOR JUAL
                        <br>
                        <span style="font-size: 19px; margin-top: 10px; display: inline-block;">BADAN PENDAPATAN DAERAH
                            PROVINSI DKI JAKARTA</span>
                    </h3>
                    <hr>
                    <h4>I. Identitas Wajib Pajak :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-10" style="margin-top: 9px;">
                            <tr>
                                <th width="150">Nama Wajib Pajak</th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->nama_pelapor }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th width="150">Alamat Wajib Pajak</th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->alamat_pelapor }}&nbsp;
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            RT
                                            <div class="form-group">
                                                <div class="form-line">
                                                    {{ $dataDetail->rt_pelapor }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            RW
                                            <div class="form-group">
                                                <div class="form-line">
                                                    {{ $dataDetail->rw_pelapor }}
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
                                            {{ $dataDetail->kel_pelapor }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kecamatan<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->kec_pelapor }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kota/Kab. Adm<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->dati2_pelapor }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Provinsi<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->prov_pelapor }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th width="150">NIK</th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->niknpwp_pelapor }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th width="150">NOPOL</th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->nopol }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th width="150">Merek</th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->merekkbm }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th width="150">Tipe</th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->typekbm }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th width="150">Tahun Pembuatan</th>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->thnbuatkbm }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </div>
                    </div>

                    <h4>II. Identitas Pembeli :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-10" style="margin-top: 9px;">
                            <tr>
                                <td>Jenis Pembeli</td>
                                <td>

                                    @if ($dataDetail->jeniswp_pembeli == 0)
                                        <div class="form-group">
                                            <div class="form-line">
                                                Orang Pribadi
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Nomor Induk Kependudukan (NIK)</label>
                                            <div class="form-line">
                                                {{ $dataDetail->niknpwp_pembeli }}
                                            </div>
                                        </div>
                                    @endif
                                    @if ($dataDetail->jeniswp_pembeli == 1)
                                        <div class="form-group">
                                            <div class="form-line">
                                                Badan
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Nomor Pokok Wajib Pajak (NPWP)</label>
                                            <div class="input-group">
                                                <div class="form-line">
                                                    {{ $dataDetail->niknpwp_pembeli }}
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>Nama Pembeli</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->nama_pembeli }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Alamat Pembeli</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->alamat_pembeli }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            RT
                                            <div class="form-group">
                                                <div class="form-line">
                                                    {{ $dataDetail->rt_pembeli }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            RW
                                            <div class="form-group">
                                                <div class="form-line">
                                                    {{ $dataDetail->rw_pembeli }}
                                                </div>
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
                                            {{ $dataDetail->kel_pembeli }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kecamatan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->kec_pembeli }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kota/Kab. Adm</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->dati2_pembeli }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Provinsi</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->prov_pembeli }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Nomor Ponsel Pembeli</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ $dataDetail->ponsel_pembeli }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Tanggal Penyerahan</td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            {{ date('d-m-Y', strtotime($dataDetail->tgl_penyerahan)) }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </div>
                    </div>


                    <h4>III Data Pendukung</h4>


                    @foreach ($dataPelayanan as $pendukung)
                        <div class="row clearfix data-pendukung">
                            <div class="col-xs-12">
                                @if ($pendukung->filetype == 'pdf')
                                    <?php $src = url('images/pdf.png'); ?>
                                    <?php $href = url('images/WP/' . auth()->user()->nik_npwp_nokehakiman . '/depepe/' . $pendukung->filelampiran); ?>
                                @elseif($pendukung->filetype == 'xls' || $pendukung->filetype == 'xlsx')
                                    <?php $src = url('images/excel.png'); ?>
                                    <?php $href = url('images/WP/' . auth()->user()->nik_npwp_nokehakiman . '/depepe/' . $pendukung->filelampiran); ?>
                                @else
                                    <?php $src = $href = url('images/WP/' . auth()->user()->nik_npwp_nokehakiman . '/depepe/' . $pendukung->filelampiran); ?>
                                @endif
                                Nama File : <span id="filename-dokumen-pendukung{{ $pendukung->dokumenid }}"><a
                                        href="{{ $href }}"
                                        target="_blank">{{ $pendukung->filelampiran }}</a></span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
