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
        <link href="{{asset('template/adminbsb')}}/plugins/light-gallery/css/lightgallery.css" rel="stylesheet">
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
<!-- 
        <style>
            .image-preview-input {
                position: relative;
                overflow: hidden;
                margin: 0px;    
                color: #333;
                background-color: #fff;
                border-color: #ccc;    
            }
            .image-preview-input input[type=file] {
                position: absolute;
                top: 0;
                right: 0;
                margin: 0;
                padding: 0;
                font-size: 20px;
                cursor: pointer;
                opacity: 0;
                filter: alpha(opacity=0);
            }          

            /* CSS Tombol Blue*/
            .button-blue {
                appearance: none;
                background-color: #2F80ED;
                border: 1px solid rgba(27, 31, 35, .15);
                border-radius: 6px;
                box-shadow: rgba(27, 31, 35, .1) 0 1px 0;
                box-sizing: border-box;
                color: #fff;
                cursor: pointer;
                display: inline-block;
                font-family: -apple-system,system-ui,"Segoe UI",Helvetica,Arial,sans-serif,"Apple Color Emoji","Segoe UI Emoji";
                font-size: 14px;
                font-weight: 600;
                line-height: 20px;
                padding: 4px 16px;
                position: relative;
                text-align: center;
                text-decoration: none;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                vertical-align: middle;
                white-space: nowrap;
            }

            .button-blue:focus:not(:focus-visible):not(.focus-visible) {
                box-shadow: none;
                outline: none;
            }

            .button-blue:hover {
                background-color: #2c974b;
            }

            .button-blue:focus {
                box-shadow: rgba(46, 164, 79, .4) 0 0 0 3px;
                outline: none;
            }

            .button-blue:disabled {
                background-color: #94d3a2;
                border-color: rgba(27, 31, 35, .1);
                color: rgba(255, 255, 255, .8);
                cursor: default;
            }

            .button-blue:active {
                background-color: #298e46;
                box-shadow: rgba(20, 70, 32, .2) 0 1px 0 inset;
            }

            /* CSS Tombol Merah*/
            .button-red {
                appearance: none;
                background-color: #F44336;
                border: 1px solid rgba(27, 31, 35, .15);
                border-radius: 6px;
                box-shadow: rgba(27, 31, 35, .1) 0 1px 0;
                box-sizing: border-box;
                color: #fff;
                cursor: pointer;
                display: inline-block;
                font-family: -apple-system,system-ui,"Segoe UI",Helvetica,Arial,sans-serif,"Apple Color Emoji","Segoe UI Emoji";
                font-size: 14px;
                font-weight: 600;
                line-height: 20px;
                padding: 4px 16px;
                position: relative;
                text-align: center;
                text-decoration: none;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                vertical-align: middle;
                white-space: nowrap;
            }

            .button-red:focus:not(:focus-visible):not(.focus-visible) {
                box-shadow: none;
                outline: none;
            }

            .button-red:hover {
                background-color: #2c974b;
            }

            .button-red:focus {
                box-shadow: rgba(46, 164, 79, .4) 0 0 0 3px;
                outline: none;
            }

            .button-red:disabled {
                background-color: #94d3a2;
                border-color: rgba(27, 31, 35, .1);
                color: rgba(255, 255, 255, .8);
                cursor: default;
            }

            .button-red:active {
                background-color: #298e46;
                box-shadow: rgba(20, 70, 32, .2) 0 1px 0 inset;
            }
        </style> -->
    </head>
    <body style="background-color: #fff;">
        <section>
            <div id="container-main" class="container-fluid">
                <form id="frmSKPOnline">
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="bg-title">
                            <h2><label id='editMode_title'></label> Permohonan SKP Online</h2>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12">
                                <small style="color: #999 !important;">Jenis Pendaftaran</small>
                                <div class="form-group m-b-0">
                                    <input  value='perorangan' name="jnsPendaftaran" type="radio" id="rbPerorangan" class="with-gap radioOpt"><label for="rbPerorangan">Perorangan/Pribadi</label>
                                    <input  value='kuasa' name="jnsPendaftaran" type="radio" id="rbKuasa" class="with-gap radioOpt" checked>
                                    <label for="rbKuasa">Kuasa/Pembeli Kendaraan</label>
                                </div>
                            </div>
                        </div>

                        <h3 class="col-12 kuasa">Identitas Kuasa/Pembeli Kendaraan</h3>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Kriteria Wajib Pajak <span class="col-red">*</span></small>
                                <div class="form-group m-b-0">
                                    @foreach($ref['jnsWP'] as $k => $v)
                                        <input  value="{{$v['id']}}" name="jnsWPKuasa" type="radio" id="kuasa_{{$v['id']}}" class="form-control with-gap radioOpt">
                                        <label for="kuasa_{{$v['id']}}">{{$v['text']}}</label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-12 m-b-5">
                                <small id="capJenisWPKuasa" style="color: #999 !important;">NPWP Kuasa/Pembeli Kendaraan <span class="col-red">*</span></small>
                                <input type="text" required class="editKuasa form-control" id="niknpwpKuasa" name="niknpwpKuasa" onfocusout="isNPWPValid(this);">
                            </div>
                        </div>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Nama Lengkap Kuasa/Pembeli Kendaraan <span class="col-red">*</span></small>
                                <input type="text" maxlength="50" required class="editKuasa form-control" id="namaKuasa" name="namaKuasa" onfocusout="isNIKValid(this);">
                            </div>
                        </div>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Alamat Kuasa/Pembeli Kendaraan <span class="col-red">*</span></small>
                                <textarea rows="3" maxlength="450" required class="editKuasa form-control no-resize" id="alamatKuasa" name="alamatKuasa"></textarea>
                            </div>
                        </div>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-4 m-b-5">
                                <small style="color: #999 !important;">Blok Kuasa/Pembeli Kendaraan</small>
                                <input type="text" maxlength="10" class="form-control" id="blokKuasa" name="blokKuasa">
                            </div>
                            <div class="col-sm-4 m-b-5">
                                <small style="color: #999 !important;">RT Kuasa/Pembeli Kendaraan <span class="col-red">*</span></small>
                                <input type="text" maxlength="3" required class="editKuasa form-control" id="rtKuasa" name="rtKuasa">
                            </div>
                            <div class="col-sm-4 m-b-5">
                                <small style="color: #999 !important;">RW Kuasa/Pembeli Kendaraan <span class="col-red">*</span></small>
                                <input type="text" maxlength="3" required class="editKuasa form-control" id="rwKuasa" name="rwKuasa">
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
                                <input type="text" required maxlength="20" class="editKuasa form-control" id="telpKuasa" name="telpKuasa">
                            </div>
                        </div>
                        <div class="row clearfix kuasa">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Email Kuasa/Pembeli Kendaraan</small>
                                <input type="text" maxlength="50" class="form-control" id="emailKuasa" name="emailKuasa">
                            </div>
                        </div>

                        <h3 class="col-12">Informasi Kendaraan</h3>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">No. Polisi</small>
                                <input type="text" readonly class="form-control" id="noPol" name="noPol">
                            </div>
                        </div>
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


                        <h3 class="col-12">Identitas Wajib Pajak</h3>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Kriteria Wajib Pajak <span class="col-red">*</span></small>
                                <div class="form-group m-b-0">
                                    @foreach($ref['jnsWP'] as $k => $v)
                                        <input  value="{{$v['id']}}" name="jnsWPPemohon" type="radio" id="pemohon_{{$v['id']}}" class="form-control with-gap radioOpt">
                                        <label for="pemohon_{{$v['id']}}">{{$v['text']}}</label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small id="capJenisWPPemohon" style="color: #999 !important;">NIK <span class="col-red">*</span></small>
                                <input type="text" required class="form-control" id="niknpwpPemohon" name="niknpwpPemohon" onfocusout="isNPWPValid(this);">
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Nama Lengkap <span class="col-red">*</span></small>
                                <input type="text" maxlength="50" required class="form-control" id="namaPemohon" name="namaPemohon" onfocusout="isNIKValid(this);">
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Alamat <span class="col-red">*</span></small>
                                <textarea rows="3" maxlength="450" required class="form-control no-resize" id="alamatPemohon" name="alamatPemohon"></textarea>
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-4 m-b-5">
                                <small style="color: #999 !important;">Blok</small>
                                <input type="text" maxlength="10" class="form-control" id="blokPemohon" name="blokPemohon">
                            </div>
                            <div class="col-sm-4 m-b-5">
                                <small style="color: #999 !important;">RT <span class="col-red">*</span></small>
                                <input type="text" maxlength="3" required class="form-control" id="rtPemohon" name="rtPemohon">
                            </div>
                            <div class="col-sm-4 m-b-5">
                                <small style="color: #999 !important;">RW <span class="col-red">*</span></small>
                                <input type="text" maxlength="3" required class="form-control" id="rwPemohon" name="rwPemohon">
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
                                    <option value=null>-Pilih Kabupaten/Kota-</option>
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
                                <input type="text" maxlength="20" required class="form-control" id="telpPemohon" name="telpPemohon">
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Email</small>
                                <input type="text" maxlength="50" class="form-control" id="emailPemohon" name="emailPemohon">
                            </div>
                        </div>

                        <h3 class="col-12">Data Pendukung</h3>
                        @foreach($dokPendukung as $k => $v)
                            @php 
                                $clsKuasa = 'editPendukung'; 
                            @endphp
                            @if($v->dokumenid == 169)
                                @php 
                                    $clsKuasa = 'editPendukungKuasa'; 
                                @endphp
                            @endif

                            <div class="row clearfix editable {{$clsKuasa}}">
                                <div class="col-sm-12 m-b-5">
                                    <small style="color: #999 !important;">{{$v->dokumen}}</small>
                                    <div class="input-group m-b-5 image-preview" id="imgPreview_{{$v->dokumenid}}">
                                        <input type="text" class="form-control " id="fileNm_{{$v->dokumenid}}" readonly>
                                        <span class="input-group-btn">
                                            <button type="button" id="previewCls_{{$v->dokumenid}}" class="button-red image-preview-clear m-r-10" style="display:none;">
                                                <i class="material-icons">cancel</i>
                                                <span>BATAL</span>
                                            </button>
                                            <div id="find_{{$v->dokumenid}}" class="button-blue image-preview-input">
                                                <i class="material-icons">search</i>
                                                <span>CARI</span>
                                                <input class="form-control" type="file" accept="image/png, image/jpeg, image/gif, .pdf" id="file_{{$v->dokumenid}}" name="file_{{$v->dokumenid}}"/>
                                            </div>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div id="aniimated-thumbnials" class="viewPendukung list-unstyled row clearfix view-only">
                            @foreach($dokPendukung as $k => $v)
                                @php 
                                    $clsKuasa = ''; 
                                @endphp
                                @if($v->dokumenid == 169)
                                    @php 
                                        $clsKuasa = 'viewPendukungKuasa'; 
                                    @endphp
                                @endif

                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 {{$clsKuasa}}">
                                    <small style="color: #999 !important;">{{$v->dokumen}}</small>
                                    <a id="doc_{{$v->dokumenid}}" href="{{asset('images')}}/icon.png" data-sub-html="{{$v->dokumen}}">
                                        <img id="thumb_{{$v->dokumenid}}" class="img-responsive thumbnail" src="{{asset('images')}}/icon.png">
                                    </a>
                                </div>
                            @endforeach
                        </div>

                        <h3 class="col-12 term">Syarat dan Ketentuan</h3>
                        <div class="row clearfix term">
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
                                <button type="button" class="button-blue save-edit"  onclick="saveSKP();" display="none">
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

        @php $randomNum = rand(0, 9999); @endphp
        <script src="{{asset('template/adminbsb')}}/plugins/bootstrap-select/js/bootstrap-select.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/bootstrap-notify/bootstrap-notify.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/waitme/waitMe.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/light-gallery/js/lightgallery-all.js?{{$randomNum}}"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/jquery-slimscroll/jquery.slimscroll.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/autosize/autosize.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>

        
        <script src="{{asset('js/jaki.js')}}?{{$randomNum}}"></script>

        <script type="text/javascript">
            var editMode = false;
            $(function () {
                /*$('#niknpwpKuasa').inputmask('99.999.999.9-999.999', {
                    placeholder: '__.___.___._-___.___'
                });
                $('#niknpwpPemohon').inputmask('9999999999999999');*/

                //Textare auto growth
                autosize($('textarea.auto-growth'));
            });

            $(document).ready(function () {
                $("#provPemohon").removeClass('form-control');
                $("#kabPemohon").removeClass('form-control');
                $("#kecPemohon").removeClass('form-control');
                renderSKPDetail();
            });
        </script>
    </body>
</html>

