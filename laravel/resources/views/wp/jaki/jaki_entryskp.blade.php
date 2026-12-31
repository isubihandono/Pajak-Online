<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
        <meta name="description" content="">
        <meta name="author" content="">
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <link href="{{asset('images')}}/icon.png" rel="shortcut icon" type="image/png">
        <title>{{env('APP_NAME')}}</title>

        <link href="{{asset('css/fonts.css')}}" rel="stylesheet" type="text/css">
        <link href="{{asset('css/material-icons.css')}}" rel="stylesheet" type="text/css">
        <link href="{{asset('css/jaki.css')}}" rel="stylesheet" type="text/css">

        <link href="{{asset('template/adminbsb')}}/plugins/bootstrap/css/bootstrap.css" rel="stylesheet">
        <link href="{{asset('template/adminbsb')}}/plugins/bootstrap-select/css/bootstrap-select.css" rel="stylesheet" />
        <link href="{{asset('template/adminbsb')}}/plugins/waitme/waitMe.css" rel="stylesheet" />
        <link href="{{asset('template/adminbsb')}}/css/style.css" rel="stylesheet">
        <script src="{{asset('template/adminbsb')}}/plugins/jquery/jquery.min.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/bootstrap/js/bootstrap.js"></script>

        <script type="text/javascript">
            var app_name = "{{env('APP_NAME')}}";
            var host = "{{request()->root()}}"+'/';
            var API_host = host;
            
            @php $jsonString = json_encode($user, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_QUOT); @endphp
            var jsonString = '{{$jsonString}}';
            var profil = $.parseJSON($.parseHTML(jsonString)[0].data);

            @php $jsonString = json_encode($assetKB, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_QUOT); @endphp
            var jsonString = '{{$jsonString}}';
            var assetKB = $.parseJSON($.parseHTML(jsonString)[0].data);

            @php $jsonString = json_encode($ref, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_QUOT); @endphp
            var jsonString = '{{$jsonString}}';
            var ref = $.parseJSON($.parseHTML(jsonString)[0].data);

            @php $jsonString = json_encode($dokPendukung, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_QUOT); @endphp
            var jsonString = '{{$jsonString}}';
            var dokPendukung = $.parseJSON($.parseHTML(jsonString)[0].data);
            
        </script>
        <style>
            .box-plat {
                border-top-left-radius: 0.5rem;
                border-bottom-left-radius: 0.5rem;
                border: 1px solid red !important;
                background-color: #e9ecef;
                font-size: 20px;
                padding-top: 2px;
                padding-bottom: 2px;
                padding-left: 2px;
                background-color: #e9ecef;
            }
            .box-angka {
                border: 1px solid red !important;
                background-color: #e9ecef;
                font-size: 20px;
                padding-top: 2px;
                padding-bottom: 2px;
                padding-left: 2px;
                background-color: #e9ecef;
            }
            .box-huruf {
                border-top-right-radius: 0.5rem;
                border-bottom-right-radius: 0.5rem;
                border: 1px solid green !important;
                font-size: 20px;
                padding: 2px;
                background-color: #e9ecef;
            }
            .nopol2FInd {
                display: block;
                width: 100%;
                padding: 0.375rem 0.75rem;
                font-size: 2.2rem;
                line-height: 1;
                color: #495057;
                /* background-color: #fff; */
                background-clip: padding-box;
                border: 1px solid #ced4da;
                border-radius: 0.25rem;
                transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
                height: 34px;
            }
        </style>
    </head>
    <body style="background-color: #fff;">
        <section>
            <div id="container-main" class="container-fluid">
                <form id="frmSKPOnline">
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="bg-title">
                            <h2><label id='editMode_title'>Tambah</label> Permohonan SKP Online</h2>
                        </div>                        
                        <h4>( <span class="col-red">*</span> ) Harus diisi </h4>
                        <div class="row clearfix">
                            <div class="col-sm-12">
                                <small style="color: #999 !important;">Jenis Pendaftaran</small>   
                                <div class="form-group m-b-0">
                                    <input  value='perorangan' name="jnsPendaftaran" type="radio" id="rbPerorangan" class="with-gap radioOpt" checked><label for="rbPerorangan">Perorangan/Pribadi</label>
                                    <input  value='kuasa' name="jnsPendaftaran" type="radio" id="rbKuasa" class="with-gap radioOpt">
                                    <label for="rbKuasa">Kuasa/Pembeli Kendaraan</label>
                                </div>
                            </div>
                        </div>

                        <h3 class="col-12 kuasa">Identitas Kuasa/Pembeli Kendaraan</h3>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Kriteria Kuasa/Pembeli Kendaraan <span class="col-red">*</span></small>
                                <div class="form-group m-b-0">
                                    @foreach($ref['jnsWP'] as $k => $v)
                                        <input  value="{{$v['id']}}" name="jnsWPKuasa" type="radio" id="kuasa_{{$v['id']}}" class="form-control with-gap radioOpt" @if($k == 0) checked @endif>
                                        <label for="kuasa_{{$v['id']}}">{{$v['text']}}</label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-12 m-b-5">
                                <small id="capJenisWPKuasa" style="color: #999 !important;">NIK Kuasa/Pembeli Kendaraan <span class="col-red">*</span></small>
                                <input type="text" required class="editKuasa form-control cekNIKKuasa" id="niknpwpKuasa" name="niknpwpKuasa" onfocusout="isNIKNPWPValid(this);">
                            </div>
                        </div>
                        <div id="container_namaPembeli" class="row clearfix kuasa">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Nama Lengkap Kuasa/Pembeli Kendaraan <span class="col-red">*</span></small>
                                <input type="text" maxlength="50" required class="editKuasa form-control dtKuasa cekNIKKuasa" id="namaKuasa" name="namaKuasa" onfocusout="isNIKNPWPValid(this);">
                            </div>
                        </div>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Alamat Kuasa/Pembeli Kendaraan <span class="col-red">*</span></small>
                                <textarea rows="3" maxlength="450" required class="editKuasa form-control no-resize dtKuasa" id="alamatKuasa" name="alamatKuasa"></textarea>
                            </div>
                        </div>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-4 m-b-5">
                                <small style="color: #999 !important;">Blok Kuasa/Pembeli Kendaraan</small>
                                <input type="text" maxlength="10" class="form-control dtKuasa" id="blokKuasa" name="blokKuasa">
                            </div>
                            <div class="col-sm-4 m-b-5">
                                <small style="color: #999 !important;">RT Kuasa/Pembeli Kendaraan <span class="col-red">*</span></small>
                                <input type="text" maxlength="3" required class="editKuasa form-control dtKuasa" id="rtKuasa" name="rtKuasa">
                            </div>
                            <div class="col-sm-4 m-b-5">
                                <small style="color: #999 !important;">RW Kuasa/Pembeli Kendaraan <span class="col-red">*</span></small>
                                <input type="text" maxlength="3" required class="editKuasa form-control dtKuasa" id="rwKuasa" name="rwKuasa">
                            </div>
                        </div>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Provinsi Kuasa/Pembeli Kendaraan <span class="col-red">*</span></small>
                                <input type="text" maxlength="35" required class="editKuasa form-control" id="provKuasa" name="provKuasa">
                            </div>
                        </div>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Kabupaten/Kota Kuasa/Pembeli Kendaraan <span class="col-red">*</span></small>
                                <input type="text" maxlength="35" required class="editKuasa form-control" id="kabKuasa" name="kabKuasa">
                            </div>
                        </div>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Kecamatan Kuasa/Pembeli Kendaraan <span class="col-red">*</span></small>
                                <input type="text" maxlength="35" required class="editKuasa form-control" id="kecKuasa" name="kecKuasa">
                            </div>
                        </div>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Kelurahan Kuasa/Pembeli Kendaraan <span class="col-red">*</span></small>
                                <input type="text" maxlength="35" required class="editKuasa form-control" id="kelKuasa" name="kelKuasa">
                            </div>
                        </div>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">No. Telepon Kuasa/Pembeli Kendaraan <span class="col-red">*</span></small>
                                <input type="text" required maxlength="20" class="editKuasa form-control dtKuasa" id="telpKuasa" name="telpKuasa">
                            </div>
                        </div>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Email Kuasa/Pembeli Kendaraan</small>
                                <input type="text" maxlength="50" class="form-control" id="emailKuasa dtKuasa" name="emailKuasa">
                            </div>
                        </div>

                        <h3 class="col-12">Informasi Kendaraan</h3>
                        <div class="row clearfix pemohon" style="display: none;">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">No. Polisi <span class="col-red">*</span></small>
                                <select class="editPemohon form-control show-tick" id="noPolPemohon" >
                                    <option value=''>Pilih Nomor Polisi</option>
                                    @if(count($assetKB))
                                        @foreach($assetKB as $k => $v)
                                            @if($v['STATUS_BDU'] == "TERDAPAT TUNGGAKAN")
                                                <option value="{{$v['NOPD']}}">{{$v['NOPD']}}</option>
                                            @endif
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">No. Polisi <span class="col-red">*</span></small>
                                <div class="input-group m-b-5">
                                    <table border="0" cellpadding="0" cellspacing="2">
                                        <tr>
                                            <td width="30px">  
                                                <div class="box-plat">
                                                    <!-- <span class="input-angkax">B</span> -->
                                                    <input type="text" name="plat" id="plat" class="nopol2FInd" value="B" disabled>
                                                </div>
                                            </td>
                                            <td width="5px">
                                                &nbsp;
                                            </td>
                                            <td width="110px">      
                                                <div class="form-outline">
                                                <div class="box-angka">                                          
                                                    <input type="text" name="noPolNr" id="noPolNr" class="nopol2FInd" placeholder="Angka" value="" required  onclick="this.select()">
                                                    <!-- <input style="border: 1px solid #ccc;" type="text" class="nopol2FInd editKuasa form-control" id="noPolNr"> -->
                                                </div>
                                            </td>
                                            <td width="5px">
                                                &nbsp;
                                            </td>
                                            <td width="110px"> 
                                                <div class="box-huruf">
                                                    <input type="text" name="noPolLtr" id="noPolLtr" class="nopol2FInd" placeholder="Huruf" value="" onclick="this.select()">
                                        <!-- <input style="border: 1px solid #ccc;" type="text" required class="nopol2FInd editKuasa form-control" id="noPolLtr"> -->
                                                </div>
                                            </td>
                                            <td width="10px">
                                                &nbsp;&nbsp;
                                            </td>
                                            <td width="50px"> 
                                                <input type="hidden" id="noPol" name="noPol">
                                                <button type="button" onClick="findNoPol4SKP('noPol');" class="button-blue">
                                                    <i class="material-icons">search</i>
                                                    <span>CEK NOPOL</span>
                                                </button>
                                            </td>
                                        </tr>
                                    </table>

                                    <!-- <span class="input-group-addon" style="width: 10%;">
                                        <h4 class="m-t-2">B</h4>
                                    </span>
                                    <div class="input-group-addon" style="width: 50%;">
                                        <input style="border: 1px solid #ccc;" type="text" class="nopol2FInd editKuasa form-control" id="noPolNr">
                                    </div>
                                    <div class="input-group-addon" style="width: 40%;">
                                        <input style="border: 1px solid #ccc;" type="text" required class="nopol2FInd editKuasa form-control" id="noPolLtr">
                                    </div>
                                    <span class="input-group-btn" style="width: 20%;">
                                        <input type="hidden" id="noPol" name="noPol">
                                        <button onClick="findNoPol4SKP('noPol');" class="btn btn-sm bg-teal">
                                            <i class="material-icons">search</i>
                                            <span>CEK NOPOL</span>
                                        </button>
                                    </span> -->
                                </div>
                            </div>
                        </div>
                        <div id="container_dataNopol">
                            <div class="row clearfix">
                                <div class="col-sm-12 m-b-5">
                                    <small style="color: #999 !important;">Pemilik Ke</small>
                                    <input type="text" readonly class="form-control" id="pemilikKe" name="pemilikKe">
                                </div>
                            </div>
                            <div class="row clearfix">
                                <div class="col-sm-12 m-b-5">
                                    <small style="color: #999 !important;">Tahun Pembuatan</small>
                                    <input type="text" readonly class="form-control" id="thnBuat" name="thnBuat">
                                </div>
                            </div>
                            <div class="row clearfix">
                                <div class="col-sm-12 m-b-5">
                                    <small style="color: #999 !important;">Type</small>
                                    <input type="text" readonly class="form-control" id="type" name="type">
                                </div>
                            </div>
                            <div class="row clearfix">
                                <div class="col-sm-12 m-b-5">
                                    <small style="color: #999 !important;">Merek</small>
                                    <input type="text" readonly class="form-control" id="merek" name="merek">
                                </div>
                            </div>
                            <div class="row clearfix">
                                <div class="col-sm-12 m-b-5">
                                    <small style="color: #999 !important;">Kapasitas Mesin (CC)</small>
                                    <input type="text" readonly class="form-control" id="kapasitasMesin" name="kapasitasMesin">
                                </div>
                            </div>
                            <div class="row clearfix">
                                <div class="col-sm-12 m-b-5">
                                    <small style="color: #999 !important;">Masa Pajak</small>
                                    <input type="text" readonly class="form-control" id="masaPajak" name="masaPajak">
                                </div>
                            </div>
                            <div class="row clearfix">
                                <div class="col-sm-12 m-b-5">
                                    <small style="color: #999 !important;">Status BDU</small>
                                    <input type="text" readonly class="form-control" id="stsBDU" name="stsBDU">
                                </div>
                            </div>
                            <div class="row clearfix">
                                <div class="col-sm-12 m-b-5">
                                    <small style="color: #999 !important;">Status Blokir</small>
                                    <input type="text" readonly class="form-control" id="stsBlokir" name="stsBlokir">
                                </div>
                            </div>
                        </div>


                        <h3 class="col-12">Identitas Wajib Pajak</h3>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Kriteria Wajib Pajak <span class="col-red">*</span></small>
                                <div class="form-group m-b-0">
                                    @foreach($ref['jnsWP'] as $k => $v)
                                        <input  value="{{$v['id']}}" name="jnsWPPemohon" type="radio" id="pemohon_{{$v['id']}}" class="form-control with-gap radioOpt" @if($k == 0) checked @endif>
                                        <label for="pemohon_{{$v['id']}}">{{$v['text']}}</label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div id="container_niknpwpPemohon" class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small id="capJenisWPPemohon" style="color: #999 !important;">NIK <span class="col-red">*</span></small>
                                @php 
                                    $readonly = 'readonly'; 
                                @endphp
                                @if(empty($user->nik_npwp_nokehakiman))
                                    @php 
                                        $readonly = ''; 
                                    @endphp
                                @endif
                                <input type="text" {{$readonly}} required class="form-control cekNIKPemohon" id="niknpwpPemohon" name="niknpwpPemohon" onfocusout="isNIKNPWPValid(this);" value="{{$user->nik_npwp_nokehakiman}}">
                            </div>
                        </div>
                        <div id="container_namaPemohon" class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Nama Lengkap <span class="col-red">*</span></small>
                                <input type="text" maxlength="50" required class="form-control dtPemohon cekNIKPemohon" id="namaPemohon" name="namaPemohon" value="{{$user->nama}}" onfocusout="isNIKNPWPValid(this);">
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Alamat <span class="col-red">*</span></small>
                                <textarea rows="3" maxlength="450" required class="form-control no-resize dtPemohon" id="alamatPemohon" name="alamatPemohon">{{$user->alamat}}</textarea>
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-4 m-b-5">
                                <small style="color: #999 !important;">Blok</small>
                                <input type="text" maxlength="10" class="form-control dtPemohon" id="blokPemohon" name="blokPemohon">
                            </div>
                            <div class="col-sm-4 m-b-5">
                                <small style="color: #999 !important;">RT <span class="col-red">*</span></small>
                                <input type="text" maxlength="3" required class="form-control dtPemohon" id="rtPemohon" name="rtPemohon" value="{{$user->rt}}">
                            </div>
                            <div class="col-sm-4 m-b-5">
                                <small style="color: #999 !important;">RW <span class="col-red">*</span></small>
                                <input type="text" maxlength="3" required class="form-control dtPemohon" id="rwPemohon" name="rwPemohon"  value="{{$user->rw}}">
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Provinsi <span class="col-red">*</span></small>
                                <select required class="form-control show-tick" id="provPemohon" name="provPemohon">
                                    <option value="31">DKI JAKARTA</option>
                                </select>
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Kabupaten/Kota <span class="col-red">*</span></small>
                                <select required class="form-control show-tick" id="kabPemohon" name="kabPemohon">
                                    <option value=''>-Pilih Kabupaten/Kota-</option>
                                    @foreach (list_kota() as $k => $v)
                                        <option value="{{ $k }}">{{ $v }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div id="container_kecPemohon" class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Kecamatan <span class="col-red">*</span></small>
                                <select required class="form-control show-tick" id="kecPemohon" name="kecPemohon">
                                </select>
                            </div>
                        </div>
                        <div id="container_kelPemohon" class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Kelurahan <span class="col-red">*</span></small>
                                <select required class="form-control show-tick" id="kelPemohon" name="kelPemohon">
                                </select>
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">No. Telepon <span class="col-red">*</span></small>
                                <input type="text" maxlength="20" required class="form-control dtPemohon" id="telpPemohon" name="telpPemohon" value="{{$user->telpPemohon}}">
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Email</small>
                                <input type="text" maxlength="50" class="form-control dtPemohon" id="emailPemohon" name="emailPemohon" value="{{$user->alamatemail}}">
                            </div>
                        </div>

                        <h3 class="col-12">Data Pendukung</h3>
                        @foreach($dokPendukung as $k => $v)
                            @php 
                                $clsKuasa = ''; 
                                $clsEditKuasa = ''; 
                                $mandatory = '';
                                $required = '';
                            @endphp
                            @if($v->dokumenid == 169)
                                @php 
                                    $clsKuasa = 'kuasa'; 
                                    $clsEditKuasa = 'editKuasa'; 
                                @endphp
                            @endif

                            @if($v->mandatory == '1')
                                @php 
                                    $mandatory = '*'; 
                                    $required = 'required';
                                @endphp
                            @endif

                            <div class="row clearfix {{$clsKuasa}}">
                                <div class="col-sm-12 m-b-5">
                                    <small style="color: #999 !important;">{{$v->dokumen}} <span class="col-red">{{$mandatory}}</span></small>
                                    <div class="input-group m-b-5 image-preview" id="imgPreview_{{$v->dokumenid}}">
                                        <input type="text" {{$required}} class="form-control {{$clsEditKuasa}}" id="fileNm_{{$v->dokumenid}}" readonly>
                                        <span class="input-group-btn">
                                            <button type="button" id="previewCls_{{$v->dokumenid}}" class="button-red image-preview-clear m-r-10" style="display:none;">
                                                <i class="material-icons">cancel</i>
                                                <span>BATAL</span>
                                            </button>
                                            <div id="find_{{$v->dokumenid}}" class="button-blue image-preview-input">
                                                <i class="material-icons">search</i>
                                                <span>CARI</span>
                                                <input class="form-control {{$clsEditKuasa}}" type="file" accept="image/png, image/jpeg, image/gif, .pdf" id="file_{{$v->dokumenid}}" name="file_{{$v->dokumenid}}"/>
                                            </div>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <h3 class="col-12">Syarat dan Ketentuan</h3>
                        <div class="row clearfix">
                            <div class="col-sm-12">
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
                                        </ol>
                                    </p>
                                </div>
                            </div>
                            <div class="col-sm-12 m-b-5 m-t-10">
                                <input type="checkbox" id="agree" class="form-control filled-in">
                                <label for="agree"><strong>Ya, Saya setuju dengan pernyataan diatas <span class="col-red">*</span></strong></label>
                            </div>
                        </div>

                        <div class="row clearfix">
                            <hr>
                            <div class="col-sm-12 text-right m-b-10">
                                <!-- <button type="button" class="button-red" onclick="window.location.href = '{{request()->root()}}/wp/jaki_pkb'; return false;"> -->
                                <button type="button" class="button-red" onclick="loadPage('wp/jaki_pkb');">
                                    <i class="material-icons">close</i>
                                    <span>KEMBALI</span>
                                </button>
                                <button type="button" class="button-blue"  onclick="saveSKP(); return false;">
                                    <i class="material-icons">save</i>
                                    <span>SIMPAN</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </section>

        <script src="{{asset('template/adminbsb')}}/plugins/bootstrap-select/js/bootstrap-select.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/waitme/waitMe.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/bootstrap-notify/bootstrap-notify.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/jquery-slimscroll/jquery.slimscroll.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/autosize/autosize.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>

        @php $randomNum = rand(0, 9999); @endphp
        <script src="{{asset('js/jaki.js')}}?{{$randomNum}}"></script>

        <script type="text/javascript">
            var editMode = false;
            $(function () {
                $('#niknpwpKuasa').inputmask('9999999999999999');
                $('#niknpwpPemohon').inputmask('9999999999999999');

                $('#noPolNr').inputmask('9999', {
                    placeholder: '____'
                });

                $('#noPolLtr').inputmask('AAA', {
                    placeholder: '___'
                });

                //Textare auto growth
                autosize($('textarea.auto-growth'));

                //Datetimepicker plugin
                /*$('.datepicker').bootstrapMaterialDatePicker({
                    format: 'dddd DD MMMM YYYY',
                    clearButton: true,
                    weekStart: 1,
                    time: false
                });*/
            });

            $(document).ready(function () {
                $('.kuasa').css('display', 'none');
                $('.editKuasa').prop('required', false);
                $('.pemohon').css('display', '');
                $('.editPemohon').prop('required', true);
            });
        </script>
    </body>
</html>

