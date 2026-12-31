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
        <link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />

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
    </head>
    <body style="background-color: #fff;">
        <section>
            <div id="container-main" class="container-fluid">
                <form id="frmLaporJual">
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="bg-title">
                            <h2><label id='editMode_title'></label> Permohonan Lapor Jual</h2>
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
                                <small id="capJenisWPPemohon" style="color: #999 !important;">NIK Wajib Pajak</small>
                                <input type="text" readonly class="form-control nik_npwp" id="niknpwpPemohon" name="niknpwpPemohon" value="{{$user->nik_npwp_nokehakiman}}">
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Nama Lengkap Wajib pajak</small>
                                <input type="text" maxlength="50" readonly class="form-control" id="namaPemohon" name="namaPemohon" value="{{$user->nama}}">
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Alamat Wajib Pajak *</small>
                                <textarea rows="3" maxlength="450" required class="form-control no-resize" id="alamatPemohon" name="alamatPemohon">{{$user->alamat}}</textarea>
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-6 m-b-5">
                                <small style="color: #999 !important;">RT *</small>
                                <input type="text" maxlength="3" required class="form-control" id="rtPemohon" name="rtPemohon" value="{{$user->rt}}">
                            </div>
                            <div class="col-sm-6 m-b-5">
                                <small style="color: #999 !important;">RW *</small>
                                <input type="text" maxlength="3" required class="form-control" id="rwPemohon" name="rwPemohon" value="{{$user->rw}}">
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Provinsi *</small>
                                <select required class="form-control show-tick" id="provPemohon" name="provPemohon">
                                    <option value="31">DKI JAKARTA</option>
                                </select>
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Kabupaten/Kota *</small>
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
                                <small style="color: #999 !important;">Kecamatan *</small>
                                <select required class="form-control show-tick" id="kecPemohon" name="kecPemohon">
                                </select>
                            </div>
                        </div>
                        <div id="container_kelPemohon" class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Kelurahan *</small>
                                <select required class="form-control show-tick" id="kelPemohon" name="kelPemohon">
                                </select>
                            </div>
                        </div>

                        <h3 class="col-12">Identitas Pembeli</h3>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Jenis Pembeli *</small>
                                <div class="form-group m-b-0">
                                    @foreach($ref['jnsWP'] as $k => $v)
                                        <input  value="{{$v['id_laporjual']}}" name="jnsWPPembeli" type="radio" id="pembeli_{{$v['id_laporjual']}}" class="form-control with-gap radioOpt" @if($k == 0) checked @endif>
                                        <label for="pembeli_{{$v['id_laporjual']}}">{{$v['text']}}</label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small id="capJenisWPPembeli" style="color: #999 !important;">NIK Pembeli *</small>
                                <input type="text" required class="form-control nik_npwp" id="niknpwpPembeli" name="niknpwpPembeli" onfocusout="isNIKNPWPValid(this);">
                            </div>
                        </div>
                        <div id="container_namaPembeli" class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Nama Lengkap Pembeli *</small>
                                <input type="text" maxlength="50" required class="form-control" id="namaPembeli" name="namaPembeli" onfocusout="isNIKNPWPValid(this);">
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Alamat Pembeli *</small>
                                <textarea rows="3" maxlength="450" required class="form-control no-resize" id="alamatPembeli" name="alamatPembeli"></textarea>
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-6 m-b-5">
                                <small style="color: #999 !important;">RT *</small>
                                <input type="text" maxlength="3" required class="form-control" id="rtPembeli" name="rtPembeli">
                            </div>
                            <div class="col-sm-6 m-b-5">
                                <small style="color: #999 !important;">RW *</small>
                                <input type="text" maxlength="3" required class="form-control" id="rwPembeli" name="rwPembeli">
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Provinsi *</small>
                                <input type="text" required class="form-control" id="provPembeli" name="provPembeli">
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Kabupaten/Kota *</small>
                                <input type="text" required class="form-control" id="kabPembeli" name="kabPembeli">
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Kecamatan *</small>
                                <input type="text" required class="form-control" id="kecPembeli" name="kecPembeli">
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Kelurahan *</small>
                                <input type="text" required class="form-control" id="kelPembeli" name="kelPembeli">
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">No. Telepon Pembeli *</small>
                                <input type="text" maxlength="20" required class="form-control" id="telpPembeli" name="telpPembeli">
                            </div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-sm-12 m-b-5">
                                <small style="color: #999 !important;">Tanggal Penyerahan *</small>
                                <input type="text" required class="form-control datepicker" id="tgl_penyerahan" name="tgl_penyerahan">
                            </div>
                        </div>

                        <h3 class="col-12">Data Pendukung</h3>
                        @foreach($dokPendukung as $k => $v)
                            <div class="editPendukung row clearfix editable">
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
                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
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
                                <label for="agree"><strong>Ya, Saya setuju dengan pernyataan diatas *</strong></label>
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
                                <button type="button" class="button-blue save-edit"  onclick="saveLaporJual();">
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
        <script src="{{asset('template/adminbsb')}}/plugins/bootstrap-notify/bootstrap-notify.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/waitme/waitMe.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/light-gallery/js/lightgallery-all.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/jquery-slimscroll/jquery.slimscroll.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/autosize/autosize.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>

        @php $randomNum = rand(0, 9999); @endphp
        <script src="{{asset('js/jaki.js')}}?{{$randomNum}}"></script>

        <script type="text/javascript">
            var editMode = false;
            $(function () {
                //Textare auto growth
                autosize($('textarea.auto-growth'));

                $('#aniimated-thumbnials').lightGallery({
                    thumbnail: true,
                    selector: 'a'
                });

                $('.datepicker').bootstrapMaterialDatePicker({
                    format: 'DD/MM/YYYY',
                    clearButton: true,
                    weekStart: 1,
                    time: false
                });
            });

            $(document).ready(function () {
                $("#provPemohon").removeClass('form-control');
                $("#kabPemohon").removeClass('form-control');
                $("#kecPemohon").removeClass('form-control');
                renderLaporJualDetail();
            });
        </script>
    </body>
</html>

