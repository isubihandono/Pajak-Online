@extends('layouts.homebsbpetugas')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-20">Detail Salnan ESPPT</h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h4 style="text-align: center;">Nomor Pelayanan : {{$detail->nopel_pajol}}
                    <span style="text-align: center; font-size: 18px; margin-top: 10px; display: inline-block;" name="no_pelayanan" id="no_pelayanan"></span>
                </h4>
                <hr>
                    @csrf
                    <h4>I. Data Salinan :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                        <tr>
                            <td>
                                <div class="input-group">
                                <h5></h5>
                                </div>
                                <div id="divnikpemohon" class="input-group">
                                    <label class="form-label">Tgl Jatuh Tempo SPPT</label>
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control"  id="nikpemohon" name="nikpemohon" value="{{$tgl_jatuh_tempo_sppt}}" placeholder="NIK Pemohon" readonly>
                                    </div>
                                </div>
                                <div id="divnikpemohon" class="input-group">
                                    <label class="form-label">Tgl Terbit SPPT</label>
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control"  id="nikpemohon" name="nikpemohon" value="{{$tgl_terbit_sppt}}" placeholder="NIK Pemohon" readonly>
                                    </div>
                                </div>
                                <div id="divnikpemohon" class="input-group">
                                    <label class="form-label">Status Pembayaran</label>
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control"  id="nikpemohon" name="nikpemohon" value="{{$detail->status_pembayaran_sppt}}" placeholder="NIK Pemohon" readonly>
                                    </div>
                                </div>
                                <div id="divnikpemohon" class="input-group">
                                    <label class="form-label">Nama TTE</label>
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control"  id="nikpemohon" name="nikpemohon" value="{{$detail->nama_tte}}" placeholder="NIK Pemohon" readonly>
                                    </div>
                                </div>

                                <div id="divnikpemohon" class="input-group">
                                    <label class="form-label">Tahun</label>
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control"  id="nikpemohon" name="nikpemohon" value="{{$detail->thn_pajak_sppt}}" placeholder="NIK Pemohon" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        </div>
                    </div>
                    <h4>II. Identitas Pemohon :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                        <tr>
                            <th width="150">Nama WAJIB PAJAK</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="nama" id="nama" placeholder="Nama WAJIB PAJAK" value="{{$detail->nm_wp_sppt}}" maxlength="100" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Alamat WAJIB PAJAK</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="alamat" id="alamat" value="{{$detail->jln_wp_sppt}}" maxlength="200" placeholder="ALAMAT WAJIB PAJAK" readonly>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        RT
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="rt" id="rt" maxlength="3" value="{{$detail->rt_wp_sppt}}" placeholder="RT WAJIB PAJAK" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        RW
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="rw" id="rw" maxlength="3" value="{{$detail->rw_wp_sppt}}" placeholder="RW WAJIB PAJAK" readonly>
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
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="propinsi_wp" id="propinsi_wp" value="{{$detail->kota_wp_sppt}}" maxlength="50" placeholder="Provinsi WAJIB PAJAK" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kota/Kab. Adm</td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="kabkot_wp" id="kabkot_wp" value="{{$detail->kota_wp_sppt}}" maxlength="50" placeholder="Kota/Kabupaten WAJIB PAJAK" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kelurahan</td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="kelurahan_wp" id="kelurahan_wp" maxlength="50" value="{{$detail->kelurahan_wp_sppt}}" placeholder="Kelurahan WAJIB PAJAK" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kode Pos</td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="kelurahan_wp" id="kelurahan_wp" maxlength="50" value="{{$detail->kd_pos_wp_sppt}}" placeholder="Kelurahan WAJIB PAJAK" readonly>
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
                            <th width="150">NOPD (Nomor Objek Pajak Daerah)</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nopd" id="nopd" maxlength="50" placeholder="NOPD" value="{{$detail->nop}}" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <th width="150">Alamat Objek Pajak</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="alamat_objek" id="alamat_objek" value="{{$detail->jalan_op}}" maxlength="200" placeholder="Alamat Objek Pajak" readonly>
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
                                    <input type="text" style="text-transform:uppercase" class="form-control" value="{{$detail->nama_dati2}}">
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kecamatan</td>
                            <td>
                                <div class="input-group">
                                <input type="text" style="text-transform:uppercase" class="form-control" value="{{$detail->nama_kec}}" readonly>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kelurahan</td>
                            <td>
                                <div class="input-group">
                                    <input type="text" style="text-transform:uppercase" class="form-control" value="{{$detail->nama_kel}}" readonly>
                                </div>
                            </td>
                        </tr>
                        </div>
                    </div>
                    <h5>Detail Bumi & Bangunan</h5>
                    <table class="table table-bordered">
                        <thead>
                          <tr>
                            <th scope="col" width="5%">No</th>
                            <th scope="col">Objek</th>
                            <th scope="col">Kelas</th>
                            <th scope="col">Luas m<sup>2</sup></th>
                            <th scope="col">NJOP per m</th>
                            <th scope="col">Total NJOP</th>

                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <th scope="row">1</th>
                            <td>Bangunan</td>
                            <td style="text-align:right;">{{$detail->kelas_bang}}</td>
                            <td style="text-align:right;">{{$detail->total_luas_bang}} m<sup>2</sup></td>
                            <td style="text-align:right;">Rp. {{fnumber($detail->njop_bang_m2)}},-</td>
                            <td style="text-align:right;">Rp. {{fnumber($detail->njop_bang_total)}},-</td>

                          </tr>
                          <tr>
                            <th scope="row">2</th>
                            <td>Bumi</td>
                            <td style="text-align:right;">{{$detail->kelas_bumi}}</td>
                            <td style="text-align:right;">{{$detail->total_luas_bumi}} m2</td>
                            <td style="text-align:right;">Rp. {{fnumber($detail->njop_bumi_m2)}},-</td>
                            <td style="text-align:right;">Rp. {{fnumber($detail->njop_bumi_total)}},-</td>

                          </tr>
                          <tr>
                            <th scope="row">3</th>
                            <td>Bumi Bangunan Bersama</td>
                            <td style="text-align:right;">{{$detail->kelas_bang_bersama}}</td>
                            <td style="text-align:right;">{{$detail->total_luas_bang_bersama}} m<sup>2</sup></td>
                            <td style="text-align:right;">Rp. {{fnumber($detail->njop_bang_bersama_m2)}},-</td>
                            <td style="text-align:right;">Rp. {{fnumber($detail->njop_bang_bersama_total)}},-</td>

                          </tr>
                          <tr>
                            <th scope="row">4</th>
                            <td>Bumi Bersama</td>
                            <td style="text-align:right;">{{$detail->kelas_bumi_bersama}}</td>
                            <td style="text-align:right;">{{$detail->total_luas_bumi_bersama}} m<sup>2</sup></td>
                            <td style="text-align:right;">Rp. {{fnumber($detail->njop_bumi_bersama_m2)}},-</td>
                            <td style="text-align:right;">Rp. {{fnumber($detail->njop_bumi_bersama_total)}},-</td>

                          </tr>
                          <tr>
                            <th scope="row">5</th>
                            <th colspan="4" style="text-align:right;">NJOP SPPT</th>
                            <th style="text-align:right;">Rp. {{fnumber($detail->njop_sppt)}},-</th>
                          </tr>
                          <tr>
                            <th scope="row">6</th>
                            <th colspan="4" style="text-align:right;">NJOPTKP SPPT</th>
                            <th style="text-align:right;">Rp. {{fnumber($detail->njoptkp_sppt)}},-</th>
                          </tr>
                          <tr>
                            <th scope="row">7</th>
                            <th colspan="4" style="text-align:right;">PBB Terhutang SPPT</th>
                            <th style="text-align:right;">Rp. {{fnumber($detail->pbb_terhutang_sppt)}},-</th>
                          </tr>
                          <tr>
                            <th scope="row">8</th>
                            <th colspan="4" style="text-align:right;">Faktor Pengurang SPPT</th>
                            <th style="text-align:right;">Rp. {{fnumber($detail->faktor_pengurang_sppt)}},-</th>
                          </tr>
                          <tr>
                            <th colspan="5">Grand Total (Rp)</th>
                            <th style="text-align:right;">Rp. {{fnumber($detail->pbb_yg_harus_dibayar_sppt)}},-</th>
                          </tr>
                          <tr>
                            <th colspan="6">Terbilang : {{$detail->terbilang}}</th>
                          </tr>
                        </tbody>
                    </table>
                    <hr>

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

@endpush
