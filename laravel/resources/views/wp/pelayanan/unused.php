@extends('layouts.homebsb')

@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-20">Detail Pelayanan</h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3 style="text-align: center; font-size: 25px; padding-bottom: 50px;">FORMULIR PELAYANAN $PAJAK_DETAIL <br>
                    <span style="font-size: 19px; margin-top: 10px; display: inline-block;">BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA</span>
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
                                        $permohonan->nama_pemohon
                                    </div>
                                </div>     
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Alamat Wajib Pajak</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                       &nbsp; $permohonan->alamat_pemohon
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        RT
                                        <div class="form-group">
                                            <div class="form-line">
                                            $permohonan->rt_pemohon
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        RW
                                        <div class="form-group">
                                            <div class="form-line">
                                            $permohonan->rw_pemohon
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
                                    $permohonan->kel_pemohon
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kecamatan<span class="col-red">*</span></td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                    $permohonan->kec_pemohon
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kota/Kab. Adm<span class="col-red">*</span></td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                    $permohonan->dati2_pemohon
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Provinsi<span class="col-red">*</span></td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                    $permohonan->prov_pemohon
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">NIK / NPWPD</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                    $permohonan->nik_npwpd_pemohon
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <!-- <tr>
                            <th width="150">NOPOL</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                       
                                    </div>
                                </div>
                            </td>
                        </tr> -->
                        <tr>
                            <th width="150">NOPD Pemohon</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                    $permohonan->nopd_pemohon
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Tipe</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                    $permohonan->no_ketetapan_pemohon
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <!-- <tr>
                            <th width="150">Tahun Pembuatan</th>
                            <td> 
                                <div class="form-group">
                                    <div class="form-line">
                                        
                                    </div>
                                </div>
                            </td>
                        </tr> -->
                    </div>
                </div>

                <!-- <h4>II. Identitas Pembeli :</h4>
                <div class="row klasifikasi">
                    <div class="col-md-10" style="margin-top: 9px;">
                        <tr>
                            <td>Jenis Pembeli</td>
                            <td>

                               
                                <div class="form-group">
                                    <div class="form-line">
                                        Orang Pribadi
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Nomor Induk Kependudukan (NIK)</label>
                                    <div class="form-line">
                                    </div>
                                </div>
                              
                                
                            </td>
                        </tr>
                        <tr>
                            <td>Nama Pembeli</td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Alamat Pembeli</td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        RT
                                        <div class="form-group">
                                            <div class="form-line">
                                               
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        RW
                                        <div class="form-group">
                                            <div class="form-line">
                                              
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
                                        
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kecamatan</td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                   
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kota/Kab. Adm</td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                       
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Provinsi</td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                       
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Nomor Ponsel Pembeli</td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Tanggal Penyerahan</td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                       
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </div> -->
                </div>


                <h4>III Data Pendukung</h4>

                <?php
                /*
                <!-- @foreach ($dataPendukung as $pendukung)
                <div class="row clearfix data-pendukung">
                    <div class="col-xs-3">
                        <?php
                        // $src = asset('images/no-image.jpg');
                        // $href = '';
                        // ?>
                        @foreach($dataPelayanan as $pelayanan)
                            @if($pelayanan->dokumenid == $pendukung->dokumenid)
                                @if($pelayanan->filetype == 'pdf')
                                    <?php //$src = url('images/pdf.png') ?>
                                    <?php //$href = url('images/WP/'. $dataDetail->niknpwp_pelapor . 'depepe/' . $pelayanan->filelampiran) ?>
                                @elseif($pelayanan->filetype == 'xls' || $pelayanan->filetype == 'xlsx')
                                    <?php // $src = url('images/excel.png') ?>
                                    <?php// $href = url('images/WP/'. $dataDetail->niknpwp_pelapor . 'depepe/' . $pelayanan->filelampiran) ?>
                                @else
                                    <?php //$src = $href = url('images/WP/'. $dataDetail->niknpwp_pelapor . 'depepe/' . $pelayanan->filelampiran) ?>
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
                @endforeach -->

                */
                ?>
            </div>
        </div>
    </div>
</div>
@endsection