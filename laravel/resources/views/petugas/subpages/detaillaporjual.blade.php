@extends('layouts.homebsbpetugas')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 col-white m-b-10">
        <h1 class="font-20">Detail Permohonan</h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3 style="text-align: center; font-size: 25px; padding-bottom: 50px;">FORMULIR PERMOHONAN LAPOR JUAL <br>
                    <span style="font-size: 19px; margin-top: 10px; display: inline-block;">BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA</span>
                </h3>
                <hr>
                    <h4>I. Identitas Wajib Pajak :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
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
                                        {{ $dataDetail->alamat_pelapor }}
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
                                    
                                    @if($dataDetail->jeniswp_pembeli == 0)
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
                                    @if($dataDetail->jeniswp_pembeli == 1)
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
                                            {{ $dataDetail->nama_pelapor }}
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
                                            {{ date('d-m-Y',strtotime($dataDetail->tgl_penyerahan)) }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </div>
                    </div>
                    

                    <h4>III Data Pendukung</h4>
                    

                    @foreach ($dataPendukung as $pendukung)
                    <div class="row clearfix data-pendukung">
                        <div class="col-xs-3">
                            <?php
                                $src = asset('images/no-image.jpg');
                                $href = '';
                            ?>
                            @foreach($dataPelayanan as $pelayanan)
                                @if($pelayanan->dokumenid == $pendukung->dokumenid)
                                    @if($pelayanan->filetype == 'pdf')
                                        <?php $src = url('images/pdf.png') ?>
                                        <?php $href = url('images/WP/'. $dataDetail->niknpwp_pelapor . 'depepe/' . $pelayanan->filelampiran) ?>
                                    @elseif($pelayanan->filetype == 'xls' || $pelayanan->filetype == 'xlsx')
                                        <?php $src = url('images/excel.png') ?>
                                        <?php $href = url('images/WP/'. $dataDetail->niknpwp_pelapor . 'depepe/' . $pelayanan->filelampiran) ?>
                                    @else
                                        <?php $src = $href = url('images/WP/'. $dataDetail->niknpwp_pelapor . 'depepe/' . $pelayanan->filelampiran) ?>
                                    @endif
                                @endif
                            @endforeach
                            <img src="{{$src}}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung{{$pendukung->dokumenid}}"
                            style="max-width: 80%; max-height: 80px;">
                            <input type="file" name="imagedokumenpendukung{{$pendukung->dokumenid}}" id="imagedokumenpendukung{{$pendukung->dokumenid}}" style="display: none;" accept="image/*;capture=camera" />
                        </div>
                        <div class="col-xs-9">
                            <p class="m-b-10 font-bold"> {{$pendukung->dokumen}} </p>
                            <span id="filename-dokumen-pendukung{{$pendukung->dokumenid}}"><a href="{{$href}}" target="_blank">{{$pendukung->dokumen}}</a></span>
                        </div>
                    </div>
                    @endforeach
            </div>
        </div>
    </div>
</div>
@endsection