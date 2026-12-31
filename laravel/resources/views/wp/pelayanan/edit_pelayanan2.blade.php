@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">Formulir Pelayanan</h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3 style="text-align: center; font-size: 25px; padding-bottom: 50px;">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>
                    BADAN PENDAPATAN DAERAH <br>
                    <span style="font-size: 19px; margin-top: 10px; display: inline-block;">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</span>
                </h3>
                <hr>
                <form action="/wp/pelayanan/update_pelayanan/{{$data_Detail->m_permohonan_id}}" method="post" enctype="multipart/form-data" id="form-pelayanan">
                    <input type="hidden" class="form-control" readonly id="m_permohonan_id" name="m_permohonan_id" value="{{$dataPelayanan->m_permohonan_id}}">
                    @csrf
                    <h4>I. Identitas Wajib Pajak :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                        <tr>
                            <th width="150">NO PELAYANAN</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="no_pelayanan" id="no_pelayanan" value="{{ $dataPelayanan->no_pelayanan }} " readonly >
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kriteria Wajib Pajak</td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="kriteria_wp" name="kriteria_wp" onchange="togglePemohon()">
                                        <option disabled>-- Perorangan/Badan --</option>
                                        <option value="0">Orang Pribadi</option>
                                        <option value="1">Badan</option>
                                    </select>
                                </div>
                                <div id="divnikpemohon" class="input-group">
                                    <label class="form-label">Nomor Induk Kependudukan (NIK)<span class="col-red">*</span></label>
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="nikpemohon" name="nikpemohon"  onKeyPress="return isNumberKey(event);"  value="{{ $dataPelayanan->nik_npwp_pemohon }}">
                                    </div>
                                </div>
                                <div id="divnpwppemohon" style="display:none">
                                    <label class="form-label">Nomor Pokok Wajib Pajak (NPWP)<span class="col-red">*</span></label>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" id="npwppemohon" name="npwppemohon"  onKeyPress="return isNumberKey(event);"  value="{{ $dataPelayanan->nik_npwp_pemohon }}">
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Nama Wajib Pajak</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nama_pemohon" id="nama_pemohon" value="{{ $dataPelayanan->nama_pemohon }}" >
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Alamat Wajib Pajak<span class="col-red">*</span></th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="alamat_pemohon" id="alamat_pemohon" value="{{ $dataPelayanan->alamat_pemohon }}"  >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        RT<span class="col-red">*</span>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="rt_pemohon" id="rt_pemohon"  maxlength="3" value="{{ $dataPelayanan->rt_pemohon }}" >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        RW<span class="col-red">*</span>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="rw_pemohon" id="rw_pemohon"  maxlength="3" value="{{ $dataPelayanan->rw_pemohon }}" >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Alamat Objek Pajak<span class="col-red">*</span></td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                     <input type="text" class="form-control" name="alamat_objek" id="alamat_objek" value="{{ $dataPelayanan->alamat_objek }}"  >
                                </div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>Provinsi<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="provinsi" name="provinsi" >
                                        <option value="31">DKI JAKARTA</option>
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Kota/Kab. Adm</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="dati2_pemohon" id="dati2_pemohon" value="{{ $dataPelayanan->dati2_pemohon }}" >
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <th width="150">Kecamatan</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="kec_pemohon" id="kec_pemohon" value="{{ $dataPelayanan->kec_pemohon }}" >
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <th width="150">Kelurahan</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="kel_pemohon" id="kel_pemohon" value="{{ $dataPelayanan->kel_pemohon }}" >
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <h4>II. Data Objek Pajak :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                        <tr>
                            <th width="150">NPWPD (Nomor Pokok Wajib Pajak Daerah)</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="npwpd_pemohon" id="npwpd_pemohon" value="{{ $dataPelayanan->npwpd_pemohon }}" >
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">NOPD (Nomor Objek Pajak Daerah)</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nopd_pemohon" id="nopd_pemohon" value="{{ $dataPelayanan->nopd_pemohon }}" >
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        <tr>
                            <th width="150">NO Ketetapan Pemohon</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="no_ketetapan_pemohon" id="no_ketetapan_pemohon" value="{{ $dataPelayanan->no_ketetapan_pemohon }}" >
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <th width="150">Kantor Pelayanan</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input readonly type="text" class="form-control" name="unitkerja" id="unitkerja" value="{{ $data_Detail->unitkerja }}" >
                                    </div>
                                </div>
                            </td>
                        </tr>




                    <td>Provinsi Objek Pajak<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="provinsi" name="provinsi" required>
                                        <option value="31">DKI JAKARTA</option>
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kota/Kab. Adm Objek Pajak<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="kabkot" name="kabkot" onchange="get_kecamatan();" required>
                                        <option>--Pilih Kabupaten/Kota--</option>
                                        @foreach(list_kota() as $kd => $nm_dati2)
                                        <option value="{{$kd}}">{{$nm_dati2}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kecamatan Objek Pajak<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="kecamatan" name="kecamatan" onchange="get_kelurahan();" required>
                                        <option value="31">--Pilih Kecamatan--</option>
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kelurahan<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="kelurahan" name="kelurahan" required>
                                        <option value="31">--Pilih Kelurahan--</option>
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>

                        <h4>IV. Pilih Jenis Pajak :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                        <tr>
                            <td>Jenis Pajak<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                        <select name="jenispajakid" class="form-control show-tick" onchange="jenis_pajak_change_handler(this);" id="jenispajakid">
                                            <option value="">--- Pilih Jenis Pajak ---</option>
                                            @if(count($jenisPajak))
                                                @foreach($jenisPajak as $pajak)
                                                    <option value="{{$pajak->jns_pajak}}">{{$pajak->jns_pajak}} - {{$pajak->nama_pajak}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                </div>
                            </td>
                        </tr>
                        </div>
                    </div>

                    <h4>V. Pilih Jenis Pelayanan :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                            <tr>
                                <td>Jenis Pelayanan<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <select name="pelayananid" class="form-control show-tick" onchange="jenis_pelayanan_change_handler(this);" id="pelayananid" ></select>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </div>
                    </div>

                    <h4>VI. Data Pendukung</h4>
                    <hr>

                    <div class="row klasifikasi data-pendukung" id="test"></div>

                    <h4>III Data Pendukung</h4>
                    <hr>
                    
                    @foreach ($dataPendukung as $pendukung)
                    
                    <div class="row clearfix data-pendukung">
                        <div class="col-xs-3">
                            <?php
                                $src = asset('FOTO/no-image.jpg');
                                $href = '';
                            ?>
                            
                                    @if($pendukung->filetype == 'pdf')
                                    $pajakonlinefiles.'/pelayanan_general/'.$folder.'/'.$nopel
                                        <?php $src = url('images/pdf.png') ?>
                                        <?php $href = url($pajakonlinefiles.'/pelayanan_general/'.$folder.'/'.$nopel.'/'.$pendukung->lampiran_dokumen) ?>
                                    @elseif($pendukung->filetype == 'xls' || $pendukung->filetype == 'xlsx')
                                        <?php $src = url('images/excel.png') ?>
                                        <?php $href = url($pajakonlinefiles.'/pelayanan_general/'.$folder.'/'.$nopel.'/'.$pendukung->lampiran_dokumen) ?>
                                    @else
                                    <?php $href = url($pajakonlinefiles.'/pelayanan_general/'.$folder.'/'.$nopel.'/'.$pendukung->lampiran_dokumen) ?>
                                    @endif
                               
                            

                            <img src="{{$src}}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung{{$pendukung->urut_dokumen}}"
                            style="max-width: 80%; max-height: 80px; cursor: pointer;"
                             onclick="upload_dokumen_pendukung('{{$pendukung->urut_dokumen}}');">
                            <input type="file" name="imagedokumenpendukung{{$pendukung->urut_dokumen}}" id="imagedokumenpendukung{{$pendukung->urut_dokumen}}" style="display: none;" accept="image/*;capture=camera"/>
                        </div>
                        <div class="col-xs-9">
                            <p class="m-b-10 font-bold"> {{$pendukung->syarat}} </p>
                            <span id="filename-dokumen-pendukung{{$pendukung->urut_dokumen}}"><a href="{{$href}}" target="_blank">{{$pendukung->lampiran_dokumen}}</a></span>
                        </div>
                    </div>
                    @endforeach
                   

                        
                        </div>
                    </div>

                   
                    <div class="row">
                        <div class="col-md-3">
                            <p class="font-bold">Syarat dan Ketentuan</p>
                        </div>
                        <div class="col-md-9 col-sm-12">
                        <div style="height: 200px; overflow-y: scroll; font-size: 11px; text-align: justify;">
                            <p>
                                BERDASARKAN PERMOHONAN AKUN PAJAK ONLINE YANG SAYA AJUKAN DAN DATA/INFORMASI/ KETERANGAN YANG TELAH SAYA ISI SERTA JELASKAN DALAM FORMULIR REGISTRASI APLIKASI PAJAK ONLINE (UNTUK SELANJUTNYA DISEBUT SEBAGAI DATA), MAKA DENGAN INI SAYA MENYATAKAN SEBAGAI BERIKUT: <br>
                                <ol>
                                    <li>BAHWA SAYA MEMBERIKAN DATA DALAM KEADAAN SEHAT JASMANI DAN ROHANI DAN TIDAK DALAM KONDISI DIPAKSA;</li>
                                    <li>BAHWA SAYA ADALAH ORANG YANG BERHAK DAN BERWENANG DALAM MEMBERIKAN DATA;</li>
                                    <li>BAHWA DATA ADALAH BENAR DAN SAH DAN DAPAT DIPERTANGGUNGJAWABKAN KEBENARAN DAN KESAHIANNYA;</li>
                                    <li>BAHWA TANAH YANG DIMOHONKAN TIDAK ADA PERMASALAHAN DAN TIDAK DALAM SENGKETA KEPEMILIKAN DENGAN PIHAK MANAPUN, BAIK SENGKETA TERHADAP SUBYEK PEMEGANG HAK, MAUPUN OBYEK HAK, TANDA-TANDA BATAS ATAU TANAMAN/BANGUNAN YANG ADA DIATAS TANAH TERSEBUT;</li>
                                    <li>BAHWA AKAN MENGIKUTI SEMUA KETENTUAN YANG ADA PADA PELAYANAN YANG DIBERIKAN;</li>
                                    <li>BAHWA DATA TIDAK MELANGGAR PERATURAN PERUNDANG-UNDANGAN YANG BERLAKU;</li>
                                    <li>BAHWA DATA TELAH DIISI DENGAN CARA DAN PROSEDUR YANG BENAR DAN TIDAK TERJADI KESALAHAN APAPUN TERMASUK TETAPI TIDAK TERBATAS ATAS KESALAHAN PENULISAN, DALAM BENTUK DAN CARA APAPUN;</li>
                                    <li>BAHWA SAYA MENYADARI BAHWA APAPUN YANG DIKELUARKAN OLEH INSTANSI YANG DIMOHON BERDASARKAN PERMOHONAN DENGAN DATA INI (TERMASUK TETAPI TIDAK TERBATAS KEPADA INFORMASI, KETERANGAN, PENJELASAN, SURAT, SURAT KETERANGAN, SURAT KEPUTUSAN, SURAT PERSETUJUAN), TIDAK MEMBERIKAN HAK, KEWENANGAN, REKOMENDASI, PERSETUJUAN APAPUN KECUALI APA YANG BENAR-BENAR DISEBUTKAN DALAM SURAT KETERANGAN, SURAT KEPUTUSAN, SURAT PERSETUJUAN DAN/ATAU DALAM BENTUK APAPUN YANG DIBERIKAN OLEH INSTANSI DAN DAPAT DIBUKTIKAN DENGAN CARA-CARA YANG DIAKUI OLEH ATURAN PERUNDANG-UNDANGAN YANG BERLAKU SEBAGAI HASIL/AKIBAT DARI PERMOHONAN BERDASARKAN DATA;</li>
                                    <li>BAHWA SAYA TIDAK DAPAT MENCABUT, MENAMBAH, MENGURANGI, MENGUBAH, DAN/ATAU MEMODIFIKASI APAPUN DAN DALAM BENTUK APAPUN DATA, KECUALI DENGAN PERSETUJUAN KEPALA INSTANSI KEPADA SIAPA PERMOHONAN BERDASARKAN DATA INI DITUJUKAN;
                                    <li>BAHWA SAYA BERSEDIA MENANGGUNG BIAYA, PENGELUARAN, RETRIBUSI, PAJAK DAN ATAU BENTUK DAN HARGA BERAPAPUN YANG DIBEBANKAN KEPADA SAYA SEBAGAI AKIBAT DARI DIBERIKANNYA DATA DAN/ATAU PERNYATAAN INI;</li>
                                    <li>DALAM HAL DAN KONDISI APAPUN TERNYATA DARI ANGKA [1] SAMPAI DENGAN [10] PERNYATAAN TERSEBUT DAPAT DIBUKTIKAN SEBALIKNYA OLEH SIAPAPUN, MAKA SAYA BERSEDIA BERTANGGUNGJAWAB DAN BERSEDIA MENERIMA SANKSI HUKUMAN APAPUN YANG DIBEBANKAN KEPADA SAYA BERDASARKAN HUKUM /KEPUTUSAN PERADILAN/PERATURAN YANG BERLAKU DAN BERSEDIA MENANGGUNG DAN MELEPASKAN BEBAN/TANGGUNGJAWAB YANG DIBEBANKAN KEPADA SETIAP APARATUR NEGARA DAN/ATAU STAF/PEKERJA DIMANA INSTANSI KEPADA SIAPA PERMOHONAN INI SAYA TUJUKAN, SEBAGAI AKIBAT TIDAK TERBUKTINYA ANGKA [1] SAMPAI DENGAN [6] DARI PERNYATAAN SAYA TERSEBUT DI ATAS BERDASARKAN HUKUM/KEPUTUSAN PERADILAN/PERATURAN PERUNDANG-UNDANGAN YANG TERJADI SEBAGAI AKIBATNYA;</li>
                                    <li>BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA TIDAK BERTANGGUNG JAWAB ATAS PIHAK-PIHAK YANG DIRUGIKAN SEBAGAI AKIBAT TIDAK TERBUKTINYA ANGKA [1] SAMPAI DENGAN [11] DARI PERNYATAAN SAYA TERSEBUT DI ATAS;</li>
                                </ol>
                            </p>
                        </div>
                            <input type="checkbox" name="agree" class="filled-in" id="agree" required>
                            <label for="agree">Saya setuju dengan pernyataan diatas <span style="color: red;">*</span></label>
                        </div>
                    </div>
                    <div class="col-red">
                        <p>Catatan:</p>
                        <ul style="list-style: none;">
                            <li>1. * Wajib diisi</li>
                            <li>2. Surat Pernyataan dilengkapi dengan materai</li>
                        </ul>
                    </div>
                    <hr>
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
<script>
    
    /*function jenis_pajak_change_handler(obj) {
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
    }*/

    function jenis_pelayanan_change_handler(obj) {
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `{{ url('wp/pelayanan/get_list_dokumen/${obj.value}') }}`,
            success: function(data) {
                // console.log(data);
                $('#test').empty(); //bersihin html jenis dokumen
                for ( var i = 0; i < data.length; i++ ) {
                    console.log(data[i].dokumenid);

                    var $required = (data[i].mandatory)==1 ? 'required' : '';
                    var $required_span = (data[i].mandatory)==1 ? '<span class="col-red">*</span>' : '';
                    var $splj = (data[i].link_dokumen) ? "(<a href='{{url('documents/"+data[i].link_dokumen+"')}}' target='_blank'>"+data[i].keterangan_dokumen+"</a>)" : "";

                    let html = '';
                    html  = '<div class="row clearfix data-pendukung">';
                    html +=    '<div class="col-xs-3">';
                    html +=        '<img src="{{ asset('images/no-image.jpg') }}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung'+data[i].dokumenid+'" style="max-width: 80%; max-height: 80px; cursor: pointer;" onclick="upload_dokumen_pendukung('+data[i].dokumenid+');">';
                    html +=        '<input type="file" name="imagedokumenpendukung'+data[i].dokumenid+'" id="imagedokumenpendukung'+data[i].dokumenid+'" style="display: none;" accept="image/*;capture=camera" '+$required+' />';
                    // html +=        '<input readonly type="text" name="namadokumen'+data[i].dokumenid+'" id="namadokumen'+data[i].dokumenid+'" style="display: visible;" value="'+data[i].dokumen+'" '+$required+' />';
                    // html +=        '<input readonly type="text" name="urutdokumen'+data[i].dokumenid+'" id="urutdokumen'+data[i].dokumenid+'" style="display: visible;" value="'+data[i].urut_dokumen+'" '+$required+' />';
                    // html +=        '<input readonly type="text" name="opsional'+data[i].dokumenid+'" id="opsional'+data[i].dokumenid+'" style="display: visible;" value="'+data[i].mandatory+'" '+$required+' />';
                    html +=    '</div>';
                    html +=    '<div class="col-xs-9">';
                    html +=        '<p class="m-b-10 font-bold"> '+data[i].dokumen+' '+$required_span+' '+$splj+'</p>';
                    html +=        '<span id="filename-dokumen-pendukung'+data[i].dokumenid+'"> </span>';
                    html +=    '</div>';
                    html +='</div>';

                    $('#test').append(html);

                }
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data jenis dokumen: ${err.responseJSON.message}`, 'error');
            }
        });
    }


    function upload_dokumen_pendukung(id) {
        $("#imagedokumenpendukung" + id).trigger("click");
        $("#imagedokumenpendukung" + id).change(function() {
            readURL(this, id)
            //console.log(id);
        })
    }

    function get_kecamatan() {
        var kd_dati2 = $('#kabkot').val();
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


    function jenis_pajak_change_handler(obj) {
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `{{ url('wp/pelayanan/get_list_layanan/${obj.value}') }}`,
            success: function(data) {
                let pelayananDropdown = $("#pelayananid");
                $('#test').empty(); //bersihin html jenis dokumen

                pelayananDropdown.empty();

                pelayananDropdown.append($("<option />").val("").text("--- Pilih Jenis Pelayanan ---"));
                data.map((pelayanan) => {
                    pelayananDropdown.append($("<option />").val(pelayanan.id_jns_pajak+'|'+pelayanan.urut).text(pelayanan.nama));
                });
                pelayananDropdown.selectpicker('refresh');
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data jenis layanan: ${err.responseJSON.message}`, 'error');
            }
        });
    }

    function jenis_pelayanan_change_handler(obj) {
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `{{ url('wp/pelayanan/get_list_dokumen/${obj.value}') }}`,
            success: function(data) {
                // console.log(data);
                $('#test').empty(); //bersihin html jenis dokumen
                for ( var i = 0; i < data.length; i++ ) {
                    console.log(data[i].dokumenid);

                    var $required = (data[i].mandatory)==1 ? 'required' : '';
                    var $required_span = (data[i].mandatory)==1 ? '<span class="col-red">*</span>' : '';
                    var $splj = (data[i].link_dokumen) ? "(<a href='{{url('documents/"+data[i].link_dokumen+"')}}' target='_blank'>"+data[i].keterangan_dokumen+"</a>)" : "";

                    let html = '';
                    html  = '<div class="row clearfix data-pendukung">';
                    html +=    '<div class="col-xs-3">';
                    html +=        '<img src="{{ asset('images/no-image.jpg') }}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung'+data[i].dokumenid+'" style="max-width: 80%; max-height: 80px; cursor: pointer;" onclick="upload_dokumen_pendukung('+data[i].dokumenid+');">';
                    html +=        '<input type="file" name="imagedokumenpendukung'+data[i].dokumenid+'" id="imagedokumenpendukung'+data[i].dokumenid+'" style="display: none;" accept="image/*;capture=camera" '+$required+' />';
                    html +=    '</div>';
                    html +=    '<div class="col-xs-9">';
                    html +=        '<p class="m-b-10 font-bold"> '+data[i].dokumen+' '+$required_span+' '+$splj+'</p>';
                    html +=        '<span id="filename-dokumen-pendukung'+data[i].dokumenid+'"> </span>';
                    html +=    '</div>';
                    html +='</div>';

                    $('#test').append(html);

                }
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data jenis layanan: ${err.responseJSON.message}`, 'error');
            }
        });
    }


    function readURL(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                filename = $('#imagedokumenpendukung' + id).val();
                //console.log(filename);
                var parts = filename.split('.');
                var ext = parts[parts.length - 1];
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
                       // console.log("masuk disni");
                        filename = $('#imagedokumenpendukung' + id).val();
                        console.log(filename);
                        $('#filename-dokumen-pendukung' + id).html(filename);
                    }
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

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
