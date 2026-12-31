@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-20">Formulir Tambah Permohonan Pelayanan</h1>
    </div>
</div>
@endsection

@section('content')
@include('common.status')
@include('common.errors')
<div class="alert bg-orange alert-dismissible" role="alert">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
            aria-hidden="true">×</span></button>
    <h4><i class="icon fa fa-exclamation-triangle" id="pesan_petugas" rows="4" name="pesan_petugas"> <?php echo $data_tmp->keterangan; ?></i></h4>
</div>
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3 style="text-align: center; font-size: 25px; padding-bottom: 50px;">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>
                    BADAN PENDAPATAN DAERAH <br>
                    <span style="font-size: 19px; margin-top: 10px; display: inline-block;">BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA</span>
                </h3>
                <h4 style="text-align: center;">Nomor Pelayanan : {{ $nopel }}
                    <span style="text-align: center; font-size: 18px; margin-top: 10px; display: inline-block;" name="no_pelayanan" id="no_pelayanan"></span>
                
                </h4>
                <hr>
                <form action="{{url('wp/pelayanan/edit_pelayanan/pembebasan23')}}" method="post" enctype="multipart/form-data" id="form-pelayanan">
                    @csrf<div>
  
                <div class="row">
                    <div class="col-md-2">
                        <label for="">Tanggal Pelayanan</label>
                    </div>
                    <div class="col-md-8">
                        <input type="date" class="form-control" id="tgl_pelayanan" name="tgl_pelayanan" readonly>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-2">
                        <label for="">Jenis Pajak <span class="col-red">*</span></label>
                    </div>
                    <div class="col-md-8">
                            <select name="jenispajakid" class="form-control" id="jenispajakid"  >
                                <option selected value="11">BEA PEROLEHAN HAK ATAS TANAH DAN BANGUNAN</option>
                            </select>
                    </div>
                </div>
                @if($lhp_formil->status_jenis_perolehan == 0 || $data_tmp->id_status_sspd == 13)
                    @if($data_tmp->id_jenis_objek == 1)
                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label jenis">Jenis Objek <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <div class="input-group" data-tip="This is the text of the tooltip2">
                                    <select class="custom-select" id="jenis_obj" name="jenis_obj" onchange="status_bphtb()" required>
                                        <option value="">Choose...</option>
                                        <option value="1" >Objek Pajak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-primary" data-toggle="tooltip" data-placement="right" title="Non Objek Adalah Objek Pajak yang tidak dikenakan BPHTB berdasarkan Pasal 3 Ayat 4 Perda 18/2010">
                                    ?
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label jenis">Jenis Objek <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <div class="input-group" data-tip="This is the text of the tooltip2">
                                    <select class="custom-select" id="jenis_obj" name="jenis_obj" onchange="status_bphtb()" required>
                                        <option value="">Choose...</option>
                                        <option value="2" >Non Objek Pajak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-primary" data-toggle="tooltip" data-placement="right" title="Non Objek Adalah Objek Pajak yang tidak dikenakan BPHTB berdasarkan Pasal 3 Ayat 4 Perda 18/2010">
                                    ?
                                </button>
                            </div>
                        </div>
                    @endif

                    <div id=jnshak class="row" style="display:none">
                        <div class="col-md-2">
                            <label class="form-label jenis_hak">Jenis Perolehan <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="alert bg-orange alert-dismissible" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                                        aria-hidden="true">×</span></button>
                                <h4><i class="icon fa fa-exclamation-triangle" id="pesan_jns_perolehan" rows="4" name="pesan_jns_perolehan"> <?php echo $lhp_formil->ket_jenis_perolehan; ?></i></h4>
                            </div>
                            <!-- <input type="text" class="form-control" value="{{ $lhp_formil->ket_jenis_perolehan }}" readonly><br> -->
                            <div class="input-group">
                                <select class="custom-select jenis_hak_tanah" name="jenis_hak_tanah" id="jenis_hak_tanah">
                                    <option value="" selected>Choose...</option>
                                    @foreach ($ref_jenis as $data)
                                    <option value="{{ $data->id_param }}"> {{ $data->nm_lookup }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div id="jnshak-non" class="row" style="display:none">
                        <div class="col-md-2">
                            <label class="form-label jenis_hak">Jenis Perolehan <span class="col-red">*</span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="alert bg-orange alert-dismissible" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                                        aria-hidden="true">×</span></button>
                                <h4><i class="icon fa fa-exclamation-triangle" id="pesan_jns_perolehan_non" rows="4" name="pesan_jns_perolehan_non"> <?php echo $lhp_formil->ket_jenis_perolehan; ?></i></h4>
                            </div>
                            <!-- <input type="text" class="form-control" value="'.$lhp_formil->ket_jenis_perolehan.'" readonly> -->
                            <div class="input-group">
                                <select class="custom-select jenis_hak_tanah" name="jenis_hak_tanah_non" id="jenis_hak_tanah_non">
                                    <option value="" selected>Choose...</option>
                                    @foreach ($ref_jenis_non as $datas)
                                    <option value="{{ $datas->id_param }}">{{ $datas->nm_lookup }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-2">
                        <label for="">Jenis Pelayanan <span class="col-red">*</span></label>
                    </div>
                    <div class="col-md-8">
                        {{--{!! Form::select('jenis_pelayanan', $jenis_pelayanan, null, ['class' => 'form-control', 'id' => 'pelayananid', 'name' => 'pelayananid']) !!}--}}
                        <select class="form-control" name="pelayananid" id="pelayananid">
                            <option selected value="11015">PEMBEBASAN</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-2">
                        <label for="">Jenis Sub Pelayanan <span class="col-red">*</span></label>
                    </div>
                    <div class="col-md-8">
                        {{--@if($lhp_formil->status_jenis_perolehan == 0 || $data_tmp->id_status_sspd == 13)
                            {!! Form::select('jenis_pelayanan_detail', ['' => '-- Pilih Sub Pelayanan --'] + $jenis_pelayanan_detail, null, ['class' => 'form-control', 'id' => 'pelayanansubid', 'name' => 'pelayanansubid', 'required' => 'required']) !!}
                        @else
                            {!! Form::select('jenis_pelayanan_detail', $jenis_pelayanan_detail, null, ['class' => 'form-control', 'id' => 'pelayanansubid', 'name' => 'pelayanansubid']) !!}
                        @endif--}}
                        <select class="form-control" name="pelayanansubid" id="pelayanansubid">
                            <option selected value="1101505">PERGUB 23 TAHUN 2023 - PEMBEBASAN BPHTB TERHADAP PEROLEHAN HAK PERTAMA KALI DENGAN NILAI PEROLEHAN OBJEK PAJAK SAMPAI DENGAN NILAI TERTENTU</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-2">
                        <label for="">Jenis Permohonan</label>
                    </div>
                    <div class="col-md-8">
                        <select class="form-control" name="jenis_permohonan" id="jenis_permohonan">
                            <option selected value="14003001">INDIVIDU</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-2">
                        <label for="">Tanggal Permohonan <span class="col-red">*</span></label>
                    </div>
                    <div class="col-md-8">
                        <input type="date" class="form-control" id="tgl_permohonan" name="tgl_permohonan" readonly>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-2">
                        <label for="">Catatan</label>
                    </div>
                    <div class="col-md-8">
                        <textarea class="form-control" id="catatan" rows="4" name="catatan" readonly><?php echo htmlspecialchars($tmp_reg->catatan_pelayanan); ?></textarea>
                    </div>
                </div>
                <hr>

                </div>
                    <div>
                        <h4>Subjek Pajak :</h4>
                        <br>
                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label nik">NIK <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="cek_nik_wp" name="cek_nik_wp" onKeyPress="return isNumberKey(event);" required readonly>
                                <img src="{{asset('images/loads.gif')}}" id="loadnik_wp" style="display: none;">
                            </div>
                            <!-- <div class="col-sm-4">
                                <div class="form-group">
                                    <button class="btn btn-primary waves-effect" type="button" onclick="checkIdentitasWP('cek_nik_wp');">CARI</button>
                                </div>
                            </div> -->
                        </div>
    
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Nama</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="nama_subjek" name="nama_subjek" readonly>
                            </div>
                        </div>
    
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Alamat</label>
                            </div>
                            <div class="col-md-8">
                                <textarea class="form-control" id="alamat_subjek" rows="4" name="alamat_subjek" readonly></textarea>
                            </div>
                        </div>
                        <hr>
                    </div>

                    <div>
                        <h4>Objek Pajak :</h4>
                        @if($lhp_formil->status_alamat_op == 0)
                            <div class="alert bg-orange alert-dismissible" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                                <i><strong>Catatan Perbaikan :</strong></i>
                                <ul>
                                    @if($lhp_formil->ket_alamat_op)
                                        <li>ALAMAT OP/JALAN = <span><?php echo $lhp_formil->ket_alamat_op; ?></span></li>
                                    @endif
                                </ul>
                            </div>
                        @endif
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">NOP PBB</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="nop_pbb" name="nop_pbb" readonly readonly>
                            </div>
                        </div>
                        <input type="number" id="id_npwpd" name="id_npwpd" hidden="true">
                        <input type="number" value="{{ $nopel }}" id="nopel" name="nopel" hidden="true">
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Nama</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="nama_objek" name="nama_objek" readonly>
                            </div>
                        </div>
                        @if($lhp_formil->status_alamat_op == 0)
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Kawasan</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="kawasan_objek" name="kawasan_objek">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Jalan</label>
                            </div>
                            <div class="col-md-8">
                                <textarea class="form-control" id="jalan_objek" rows="2" name="jalan_objek"></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for=""></label>
                            </div>
                            <div class="row">
                                <div class="col-md-1" style="text-align: right;">
                                    <label for="">Blok/No</label>
                                </div>
                                <div class="col-md-1">
                                    <input type="text" class="form-control" id="blok_objek" name="blok_objek">
                                </div>
                                <div class="col-md-1" style="text-align: right;">
                                    <label for="">RT</label>
                                </div>
                                <div class="col-md-1">
                                    <input type="text" class="form-control" id="rt_objek" name="rt_objek">
                                </div>
                                <div class="col-md-1" style="text-align: right;">
                                    <label for="">RW</label>
                                </div>
                                <div class="col-md-1">
                                    <input type="text" class="form-control" id="rw_objek" name="rw_objek">
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Kawasan</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="kawasan_objek" name="kawasan_objek" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Jalan</label>
                            </div>
                            <div class="col-md-8">
                                <textarea class="form-control" id="jalan_objek" rows="2" name="jalan_objek" readonly></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for=""></label>
                            </div>
                            <div class="row">
                                <div class="col-md-1" style="text-align: right;">
                                    <label for="">Blok/No</label>
                                </div>
                                <div class="col-md-1">
                                    <input type="text" class="form-control" id="blok_objek" name="blok_objek" readonly>
                                </div>
                                <div class="col-md-1" style="text-align: right;">
                                    <label for="">RT</label>
                                </div>
                                <div class="col-md-1">
                                    <input type="text" class="form-control" id="rt_objek" name="rt_objek" readonly>
                                </div>
                                <div class="col-md-1" style="text-align: right;">
                                    <label for="">RW</label>
                                </div>
                                <div class="col-md-1">
                                    <input type="text" class="form-control" id="rw_objek" name="rw_objek" readonly>
                                </div>
                            </div>
                        </div>
                        @endif
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Kota</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="kota_objek" rows="2" name="kota_objek" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Kecamatan</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="kecamatan_objek" rows="2" name="kecamatan_objek" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Kelurahan</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="kelurahan_objek" rows="2" name="kelurahan_objek" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">NOPD</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="nopd_objek" rows="2" name="nopd_objek" readonly>
                            </div>
                        </div>
                    </div>
                    <hr>

                    @if($lhp_formil->status_jenis_perolehan == 0 || $lhp_formil->status_no_sertipikat == 0 || $lhp_formil->status_tgl_akta == 0 || $lhp_formil->status_jenis_akta == 0 || $lhp_formil->status_no_akta == 0 || $data_tmp->id_status_sspd == 13)
                        @if($DatPelayananLampiran->source_pajak == 'MIGPGB23')
                            <div>
                                <div class="row">
                                    <label class="col-md-12 control-label">
                                        <h4>Akta & Hak</h4>
                                    </label>
                                </div>

                                @if($lhp_formil->status_jenis_perolehan == 0 || $data_tmp->id_status_sspd == 13)
                                    <div class="alert bg-orange alert-dismissible" role="alert">
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                                                aria-hidden="true">×</span></button>
                                        <i><strong>Catatan Perbaikan :</strong></i>
                                        <ul>
                                            <li>JIKA JENIS PEROLEHAN DIPERBAIKI MAKA AKTA & HAK JUGA DIPERBAIKI</li>
                                        </ul>
                                    </div>
                                @elseif($lhp_formil->status_no_sertipikat == 0 || $lhp_formil->status_tgl_akta == 0 || $lhp_formil->status_jenis_akta == 0 || $lhp_formil->status_no_akta == 0)
                                    <div class="alert bg-orange alert-dismissible" role="alert">
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                                        <i><strong>Catatan Perbaikan :</strong></i>
                                        <ul>
                                            @if($lhp_formil->ket_jenis_akta)
                                                <li>JENIS AKTA = <span><?php echo $lhp_formil->ket_jenis_akta; ?></span></li>
                                            @endif
                                            @if($lhp_formil->ket_tgl_akta)
                                                <li>TANGGAL AKTA = <span><?php echo $lhp_formil->ket_tgl_akta; ?></span></li>
                                            @endif
                                            @if ($lhp_formil->ket_no_akta)
                                                <li>NOMOR AKTA = <span><?php echo $lhp_formil->ket_no_akta; ?></span></li>
                                            @endif
                                            @if ($lhp_formil->ket_no_sertipikat)
                                                <li>NOMOR SERTIPIKAT = <span><?php echo $lhp_formil->ket_no_sertipikat; ?></span></li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label class="form-label">Jenis Akta <span class="col-red">*</span></label>
                                            </div>
                                            <div class="col-md-8">
                                            <select class="form-control" id="jenis_akta" name="jenis_akta" required onchange="selectedJenisAkta()">
                                                <option value="" selected>Choose...</option>
                                                @foreach ($ref_akta as $data)
                                                <option value="{{ $data->id_param }}" > {{ $data->nm_lookup }}</option>
                                                @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label tanggal_akta">Tanggal Akta <span class="col-red">*</span></label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="date" class="form-control tanggal_akta" name="tanggal_akta" id="tanggal_akta" required>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label nomor_akta">Nomor Akta <span class="col-red">*</span></label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="text" class="form-control" name="nomor_akta" id="nomor_akta" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label class="form-label">Jenis Surat Hak <span class="col-red">*</span></label>
                                            </div>
                                            <div class="col-md-8">
                                            <select class="form-control" id="jenis_hak" name="jenis_hak" required>
                                                <option value="">Choose...</option>
                                            </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label tanggal_surat_hak">Tanggal Surat Hak <span class="col-red">*</span></label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="date" class="form-control tanggal_surat_hak" name="tanggal_surat_hak" id="tanggal_surat_hak" required>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label nomor_surat_hak">Nomor Surat Hak <span class="col-red">*</span></label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="text" class="form-control" name="nomor_surat_hak" id="nomor_surat_hak" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label tgl_diterima_hak">Tanggal Diterimanya Akta Pemberian Hak </label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="date" class="form-control" name="tgl_diterima_hak" id="tgl_diterima_hak">
                                    </div>
                                </div>
                            </div>
                        @else
                            <div>
                                <div class="row">
                                    <label class="col-md-12 control-label">
                                        <h4>Akta & Hak</h4>
                                    </label>
                                </div>

                                @if($lhp_formil->status_jenis_perolehan == 0 || $data_tmp->id_status_sspd == 13)
                                    <div class="alert bg-orange alert-dismissible" role="alert">
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                                                aria-hidden="true">×</span></button>
                                        <i><strong>Catatan Perbaikan :</strong></i>
                                        <ul>
                                            <li>JIKA JENIS PEROLEHAN DIPERBAIKI MAKA AKTA & HAK JUGA DIPERBAIKI</li>
                                        </ul>
                                    </div>
                                @elseif($lhp_formil->status_no_sertipikat == 0 || $lhp_formil->status_tgl_akta == 0 || $lhp_formil->status_jenis_akta == 0 || $lhp_formil->status_no_akta == 0)
                                    <div class="alert bg-orange alert-dismissible" role="alert">
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                                        <i><strong>Catatan Perbaikan :</strong></i>
                                        <ul>
                                            @if($lhp_formil->ket_jenis_akta)
                                                <li>JENIS AKTA = <span><?php echo $lhp_formil->ket_jenis_akta; ?></span></li>
                                            @endif
                                            @if($lhp_formil->ket_tgl_akta)
                                                <li>TANGGAL AKTA = <span><?php echo $lhp_formil->ket_tgl_akta; ?></span></li>
                                            @endif
                                            @if ($lhp_formil->ket_no_akta)
                                                <li>NOMOR AKTA = <span><?php echo $lhp_formil->ket_no_akta; ?></span></li>
                                            @endif
                                            @if ($lhp_formil->ket_no_sertipikat)
                                                <li>NOMOR SERTIPIKAT = <span><?php echo $lhp_formil->ket_no_sertipikat; ?></span></li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label class="form-label">Jenis Akta <span class="col-red">*</span></label>
                                            </div>
                                            <div class="col-md-8">
                                            <select class="form-control" id="jenis_akta" name="jenis_akta" required onchange="selectedJenisAkta()">
                                                <!-- <option selected value="{{-- $dtakta->id_akta --}}" >{{-- $dtakta->nm_lookup --}}</option> -->
                                                <option value="" selected>Choose...</option>
                                                @foreach ($ref_akta as $data)
                                                <option value="{{ $data->id_param }}" {{ $data->id_param == $dtakta->id_akta ? 'selected' : '' }}> {{ $data->nm_lookup }}</option>
                                                @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label tanggal_akta">Tanggal Akta <span class="col-red">*</span></label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="date" class="form-control tanggal_akta" name="tanggal_akta" id="tanggal_akta" value="{{ \Carbon\Carbon::parse($dtakta->tgl_akta)->format('Y-m-d') }}" required>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label nomor_akta">Nomor Akta <span class="col-red">*</span></label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="text" class="form-control" name="nomor_akta" id="nomor_akta" value="{{ $dtakta->no_akta }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label class="form-label">Jenis Surat Hak <span class="col-red">*</span></label>
                                            </div>
                                            <div class="col-md-8">
                                            <select class="form-control" id="jenis_hak" name="jenis_hak" required>
                                                <option selected value="{{ $dtsertifikat->id_sertipikat }}" >{{ $dtsertifikat->nm_lookup }}</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label tanggal_surat_hak">Tanggal Surat Hak <span class="col-red">*</span></label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="date" class="form-control tanggal_surat_hak" name="tanggal_surat_hak" id="tanggal_surat_hak" value="{{ \Carbon\Carbon::parse($dtakta->tgl_sertipikat)->format('Y-m-d') }}" required>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label nomor_surat_hak">Nomor Surat Hak <span class="col-red">*</span></label>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="text" class="form-control" name="nomor_surat_hak" id="nomor_surat_hak" value="{{ $dtakta->no_sertipikat }}" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label tgl_diterima_hak">Tanggal Diterimanya Akta Pemberian Hak </label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="date" class="form-control" name="tgl_diterima_hak" id="tgl_diterima_hak" value="{{ \Carbon\Carbon::parse($dtakta->tgl_terima_akta)->format('Y-m-d') }}">
                                    </div>
                                </div>
                            </div>
                        @endif
                    @elseif($DatPelayananLampiran->source_pajak == 'MIGPGB23')
                    <!-- Akta & Hak -->
                    <div>
                        <div class="row">
                            <label class="col-md-12 control-label">
                                <h4>Akta & Hak</h4>
                            </label>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label">Jenis Akta <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                    <select class="form-control" id="jenis_akta" name="jenis_akta" required onchange="selectedJenisAkta()">
                                        <option value="" selected>Choose...</option>
                                        @foreach ($ref_akta as $data)
                                        <option value="{{ $data->id_param }}" > {{ $data->nm_lookup }}</option>
                                        @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label tanggal_akta">Tanggal Akta <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="date" class="form-control tanggal_akta" name="tanggal_akta" id="tanggal_akta" required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label nomor_akta">Nomor Akta <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nomor_akta" id="nomor_akta" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label">Jenis Surat Hak <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                    <select class="form-control" id="jenis_hak" name="jenis_hak" required>
                                        <option value="">Choose...</option>
                                    </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label tanggal_surat_hak">Tanggal Surat Hak <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="date" class="form-control tanggal_surat_hak" name="tanggal_surat_hak" id="tanggal_surat_hak" required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label nomor_surat_hak">Nomor Surat Hak <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nomor_surat_hak" id="nomor_surat_hak" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label tgl_diterima_hak">Tanggal Diterimanya Akta Pemberian Hak </label>
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control" name="tgl_diterima_hak" id="tgl_diterima_hak">
                            </div>
                        </div>
                    </div>
                    @else
                      <!-- Akta & Hak -->
                    <div>
                        <div class="row">
                            <label class="col-md-12 control-label">
                                <h4>Akta & Hak</h4>
                            </label>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label">Jenis Akta <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                    <select class="form-control" id="jenis_akta" name="jenis_akta" required onchange="selectedJenisAkta()" readonly>
                                        <option selected value="{{ $dtakta->id_akta }}" >{{ $dtakta->nm_lookup }}</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label tanggal_akta">Tanggal Akta <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control tanggal_akta" name="tanggal_akta" id="tanggal_akta" value="{{ \Carbon\Carbon::parse($dtakta->tgl_akta)->format('Y-m-d') }}" required readonly>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label nomor_akta">Nomor Akta <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nomor_akta" id="nomor_akta" value="{{ $dtakta->no_akta }}" required readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label">Jenis Surat Hak <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                    <select class="form-control" id="jenis_hak" name="jenis_hak" required>
                                        <option selected value="{{ $dtsertifikat->id_sertipikat }}" >{{ $dtsertifikat->nm_lookup }}</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label tanggal_surat_hak">Tanggal Surat Hak <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control tanggal_surat_hak" name="tanggal_surat_hak" id="tanggal_surat_hak" value="{{ \Carbon\Carbon::parse($dtakta->tgl_sertipikat)->format('Y-m-d') }}" required readonly>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label nomor_surat_hak">Nomor Surat Hak <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="nomor_surat_hak" id="nomor_surat_hak" value="{{ $dtakta->no_sertipikat }}" required readonly>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label tgl_diterima_hak">Tanggal Diterimanya Akta Pemberian Hak </label>
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control" name="tgl_diterima_hak" id="tgl_diterima_hak">
                            </div>
                        </div>
                    </div>
                    @endif

                    <hr>

                    @if(empty($data_tmp->nik_ppat) || empty($data_tmp->npwp_ppat) || empty($data_tmp->nama_ppat) || $lhp_formil->status_nama_ppat == 0)
                    <div>
                        <label class="control-label">
                            <h3>PPAT</h3>
                        </label>

                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label nik_ppat">NIK PPAT <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="nik_ppat" id="nik_ppat"
                                onKeyPress="return isNumberKey(event);" onpaste="validateNumberInput(this)" maxlength=16 value="{{ $data_tmp->nik_ppat }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label npwp_ppat">NPWP PPAT <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="npwp_ppat" id="npwp_ppat"
                                onKeyPress="return isNumberKey(event);" onpaste="validateNumberInput(this)" maxlength=16 value="{{ $data_tmp->npwp_ppat }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label nama_ppat">Nama PPAT <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="nama_ppat" id="nama_ppat" value="{{ $data_tmp->nama_ppat }}"
                                    required>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    @elseif($data_tmp->nik_ppat != null || $data_tmp->npwp_ppat != null || $data_tmp->nama_ppat != null)
                    <div>
                        <label class="control-label">
                            <h3>PPAT</h3>
                        </label>

                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label nik_ppat">NIK PPAT <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="nik_ppat" id="nik_ppat" value="{{ $data_tmp->nik_ppat }}"
                                onKeyPress="return isNumberKey(event);" onpaste="validateNumberInput(this)" maxlength=16 readonly required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label npwp_ppat">NPWP PPAT <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="npwp_ppat" id="npwp_ppat" value="{{ $data_tmp->npwp_ppat }}"
                                onKeyPress="return isNumberKey(event);" onpaste="validateNumberInput(this)" maxlength=16 readonly required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label nama_ppat">Nama PPAT <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="nama_ppat" id="nama_ppat" value="{{ $data_tmp->nama_ppat }}"
                                    readonly required>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    @endif

                    <input type="text" id="id_nopd" name="id_nopd" value="{{$id_nopd}}" style="display:none">
                    <hr>
                    <h4>DOKUMEN PENDUKUNG</h4>
                    <h5><span class="col-red">Perhatian :</span><h5>
                    <i>
                    <div>* File yang di input tidak boleh lebih dari 3MB</div>
                    <div>* File yang di input harus berformat (JPG, JPEG, PNG, PDF)</div></i>
                    <br>
                    <div id="dokumen"></div>

                    <a href="/wp/pelayanan" class="btn btn-lg bg-red waves-effect">Kembali</a>
                    <input id="submit" type="submit" class="btn btn-lg bg-blue waves-effect pull-right" value="Simpan">
                </form>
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
                <p>"Kolom bertanda (<span class="col-red">*</span>) harus diisi!"</p>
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
<script type="text/javascript">
var datphp = '<?= json_encode($ref_hak) ?>'

$('#nikpemohon').inputmask('9999999999999999');
$('#npwppemohon').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });


$(document).ready(function() {
    document.getElementById('tgl_pelayanan').value = moment().format('YYYY-MM-DD');
    document.getElementById('tgl_permohonan').value = moment().format('YYYY-MM-DD');
})


    function jenis_pajak_change_handler(obj) {
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `{{ url('wp/get_list_layanan/${obj.value}') }}`,
            success: function(data) {
                
                let pelayananDropdown = $("#pelayananid");
                $('#data-pendukung').empty(); //bersihin html jenis dokumen
                
                pelayananDropdown.empty();
                pelayananDropdown.selectpicker('refresh');
                
                pelayananDropdown.append($("<option />").val("").text("Objek Baru"));
                //var y= $("#pelayananid").val();
                //alert(y);
                data.map((pelayanan) => {
                    pelayananDropdown.append($("<option />").val(pelayanan.id_jns_pajak+'|'+pelayanan.urut+'|'+pelayanan.id_jns_pelayanan).text(pelayanan.nama));
                });
                pelayananDropdown.selectpicker('refresh');
                jenis_pelayanan_change_handler_new(obj);
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data jenis layanan: ${err.responseJSON.message}`, 'error');
            }
        });
        reset_data_pendukung();
    }

    function jenis_pelayanan_change_handler_new(obj) {
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `{{ url('wp/pelayanan/get_list_sub_layanan/${obj.value}') }}`,
            success: function(data) {
                let pelayananDropdown = $("#pelayanansubid");
                pelayananDropdown.selectpicker('refresh');

                pelayananDropdown.empty();
                
                pelayananDropdown.append($("<option />").val("").text("--- Pilih Sub Jenis Pelayanan ---"));
                
                data.map((pelayanan) => {
                     pelayananDropdown.append($("<option />").val(pelayanan.id_jns_pelayanan+'|'+pelayanan.urut_detail_pelayanan+'|'+pelayanan.id_jns_pajak+'|'+pelayanan.urut+'|'+pelayanan.id_jns_pelayanan_det).text(pelayanan.nm_pelayanan_detail));
                });
                pelayananDropdown.selectpicker('refresh');
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data jenis Sub layanan: ${err.responseJSON.message}`, 'error');
            }
        });
        reset_data_pendukung();
    }

    // $('#pelayanansubid').on('change', function(e){
    //     let detail = parseInt(this.value.substr(this.value.length-1, this.value.length))
    //     console.log(detail);
    //     jenis_sub_pelayanan_change_handler_new(detail);
    // });

    $(document).ready(function() {
        var req = 0;
        var ceksubid = $('#pelayanansubid').val();
        var pelayanan = {{$pelayanan}}
        var id_nopd = {{$id_nopd}}
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `get_list_dokumen_coretax?pelayanan=${pelayanan}&detail=${req}&id=${id_nopd}`,
            success: function(data) {
                $('#dokumen').html(data.html);
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data document pendukung: ${err.responseJSON.message}`, 'error');
            }
        })
    })

    $('#pelayanansubid').on('change', function(e){
        var req = this.value.substr(this.value.length-1, this.value.length);
        var pelayanan = {{$pelayanan}}
        var id_nopd = {{$id_nopd}}
        var jenis_obj = $('#jenis_obj option:selected').val();
        var jns_perolehan = $('#jenis_hak_tanah').val();
        var jns_perolehan_non = $('#jenis_hak_tanah_non').val();
        var url_pelayanan_sub;

        if(jenis_obj == 1) {
            url_pelayanan_sub = `get_list_dokumen_coretax?pelayanan=${pelayanan}&detail=${req}&id=${id_nopd}&jenis_obj=${jenis_obj}&jns_perolehan=${jns_perolehan}`;
        } else {
            url_pelayanan_sub = `get_list_dokumen_coretax?pelayanan=${pelayanan}&detail=${req}&id=${id_nopd}&jenis_obj=${jenis_obj}jns_perolehan_non=${jns_perolehan_non}`;
        }
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: url_pelayanan_sub,
            success: function(data) {
                $('#dokumen').html(data.html);
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data document pendukung: ${err.responseJSON.message}`, 'error');
            }
        });
    })

    function reset_data_pendukung() {
        // reset to default, just in case user update the list again
        $("#metode-data-pendukung-id").val("0").change();
        $('#data-pendukung').empty();
    }

    // Old Change jenis_pelayananan    
    function jenis_pelayanan_change_handler(obj) {
        // enable dropdown
        $('#metode-data-pendukung-id').removeAttr('disabled');
        selectedSubPelayanan = obj.value;
        reset_data_pendukung();
    }

    function upload_dokumen(id) {
        $('#dokumen'+id).trigger('click');
        $('#dokumen'+id).change(function() {
            readURL(this, id)
        })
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

    function readURL(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                filename = $('#dokumen'+id).val();
                var parts = filename.split('.');
                var ext = parts[parts.length - 1];
                if (!isImage(ext)) {
                    swal("Perhatian", "File yang di input tidak sesuai ketentuan (JPG, JPEG, PNG, PDF).", "error");
                    $('#dokumen'+id).val('');
                    $('#dokumen_photo'+id).attr('src', "{{asset('images/no-image.jpg')}}");
                    $('#filename_dokumen'+id).html('');
                } else {
                    if (input.files[0].size > 3145728) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 3MB.", "error");
                    } else {
                        if (ext == 'xls' || ext == 'xlsx') {
                            $('#dokumen_photo'+id).attr('src', "{{asset('images/excel.png')}}");
                        } else if (ext == 'pdf') {
                            $('#dokumen_photo'+id).attr('src', "{{asset('images/pdf.png')}}");
                        } else {
                            $('#dokumen_photo'+id).attr('src', e.target.result);
                        }
                        filename = $('#dokumen'+id).val();
                        $('#filename_dokumen'+id).html(filename);
                    }
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
   
$(document).ready(function() {
    $('#cek_nik_wp').val("{{ $data_tmp->npwpd_new }}");
    $('#nama_subjek').val("{{ $data_tmp->nama }}");
    $('#nama_objek').val("{{ $data_tmp->nama_op }}");
    $('#kawasan_objek').val("{{ $data_tmp->kawasan }}");
    $('#alamat_subjek').val("{{ str_replace("\r\n", "", $data_tmp->alamat) }}");
    $('#jalan_objek').val("{{ $data_tmp->jalan }}");
    $('#blok_objek').val("{{ $data_tmp->blok_no }}");
    $('#rt_objek').val("{{ $data_tmp->rt }}");
    $('#rw_objek').val("{{ $data_tmp->rw }}");
    $('#kota_objek').val("{{ $data_tmp->kota }}");
    $('#kecamatan_objek').val("{{ $data_tmp->kecamatan }}");
    $('#kelurahan_objek').val("{{ $data_tmp->kelurahan }}");
    $('#nopd_objek').val("{{ $data_tmp->nopd }}");
    $('#nop_pbb').val("{{ $data_tmp->nop_pbb }}");
    $('#id_npwpd').val("{{ $data_tmp->id_npwpd }}")
    $('select').selectpicker()
})

function checkIdentitasWP(jenis) {

let type = ''
let id_no = '';

if (jenis == "cek_nik_wp") {
    type = 'nik'
    id_no = $('#cek_nik_wp').val()
} else {
    type = 'npwp'
    id_no = $('#cek_npwp_badan').val()
}

$('#loadnik_wp').show()
$.ajax({
    url: "{{url('checkDataPenjual')}}",
    data: {
        _token: '{{ csrf_token() }}',
         id: id_no,
         type: type,
         },
    type: 'GET',
    dataType: 'json',
    success: function(data) {
        $('#loadnik_wp').hide();

        console.log(data);
        if(jenis == "cek_nik_wp") {
            if(data.valid) {
                let alamat_lengkap = data.alamat + " RT/RW " + data.rt +"/"+ data.rw + " " + "Kec. " + data.kecamatan + " " + "Kel. " + data.kelurahan +" "+ data.kabkot +" "+ data.provinsi
                $('#nama_subjek').val(data.nama);
                $('#alamat_subjek').val(alamat_lengkap);
           
            } else {
                swal(data.message, "", "error");
            }
        }
        
    },
    error: function(data) {
        $('#loadwp-'+type).hide();
        console.log(data);
    }
});
}

function getDataHak(data) {
    $('#jenis_hak').empty();
    $('#jenis_hak').selectpicker('refresh')
    if (data == "11002009") {
        $("#jenis_hak").append(`<option value="11004015"> Surat Keputusan Pemberian Hak dari BPN (SK Kantor Pertanahan)</option>`)
        // var optVal = '11004015'
        // var optTxt = 'Surat Keputusan Pemberian Hak dari BPN (SK Kantor Pertanahan)'
        // $('#jenis_hak').prepend(new Option(optTxt, optVal))
    } else {
        var jsonParsed = JSON.parse(datphp)
        for (var i = 0; i < jsonParsed.length; i++) {
            if(jsonParsed[i].id_param != "11004015"){
                $('#jenis_hak').append(`<option value="` + jsonParsed[i].id_param + `">` + jsonParsed[i].nm_lookup + `</option>`)
            }
        }
    }
    $('#jenis_hak').selectpicker('refresh')
}

function selectedJenisAkta() {
    var jenis_akta = $('#jenis_akta').val()
    getDataHak(jenis_akta)
}

$(function() {
        $('#form-pelayanan').validate({
            ignore: [],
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
            }
        });
    });

//allow number only
function isNumberKey(evt)
{
    var charCode = (evt.which) ? evt.which : evt.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57))
    return false;

    return true;
}

function validateNumberInput(input) {
    var pastedValue = event.clipboardData.getData('Text');
    if (isNaN(pastedValue)) {
        event.preventDefault();
    }
}

$('#jenis_hak_tanah').on('change', function(e){
    var req = this.value.substr(this.value.length-1, this.value.length);
    var pelayanan = {{$pelayanan}}
    var id_nopd = {{$id_nopd}}
    var jenis_obj = $('#jenis_obj option:selected').val();
    var jns_perolehan = $('#jenis_hak_tanah').val();
    $.ajax({
        type: 'GET',
        dataType: 'json',
        url: `get_list_dokumen_coretax?pelayanan=${pelayanan}&detail=${req}&id=${id_nopd}&jenis_obj=${jenis_obj}&jns_perolehan=${jns_perolehan}`,
        success: function(data) {
            $('#dokumen').html(data.html);
        },
        error: function(err) {
            swal("Oops", `Gagal mengambil data document pendukung: ${err.responseJSON.message}`, 'error');
        }
    });
})

$('#jenis_hak_tanah_non').on('change', function(e){
    var req = this.value.substr(this.value.length-1, this.value.length);
    var pelayanan = {{$pelayanan}}
    var id_nopd = {{$id_nopd}}
    var jenis_obj = $('#jenis_obj option:selected').val();
    var jns_perolehan_non = $('#jenis_hak_tanah_non').val();
    $.ajax({
        type: 'GET',
        dataType: 'json',
        url: `get_list_dokumen_coretax?pelayanan=${pelayanan}&detail=${req}&id=${id_nopd}&jenis_obj=${jenis_obj}&jns_perolehan_non=${jns_perolehan_non}`,
        success: function(data) {
            $('#dokumen').html(data.html);
        },
        error: function(err) {
            swal("Oops", `Gagal mengambil data document pendukung: ${err.responseJSON.message}`, 'error');
        }
    });
})

function status_bphtb() {

    var jenisObj = $('#jenis_obj option:selected').val();
    // alert(jenisObj);
    if (jenisObj == 1) {
        $('#jnshak').show();
        $('#jnshak-non').hide();
        $('#jenis_hak_tanah').prop('required',true);
        $('#jenis_hak_tanah_non').prop('required',false);

    } else if(jenisObj == 2) { //PENGENAAN jenis objek non objek
        $('#jnshak-non').show();
        $('#jnshak').hide();
        $('#jenis_hak_tanah_non').prop('required',true);
        $('#jenis_hak_tanah').prop('required',false);

    }
    document.getElementById('jenis_obj').readonly = true;
}

</script>
@endpush
