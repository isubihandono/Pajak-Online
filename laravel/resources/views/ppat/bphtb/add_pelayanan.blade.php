@extends('layouts.homebsbppat')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-20">Formulir Tambah Permohonan Pelayanan</h1>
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
                    <span style="font-size: 19px; margin-top: 10px; display: inline-block;">BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA</span>
                </h3>
                <h4 style="text-align: center;">Nomor Pelayanan : 
                    <span style="text-align: center; font-size: 18px; margin-top: 10px; display: inline-block;" name="no_pelayanan" id="no_pelayanan"></span>
                </h4>
                <hr>
                <form action="{{url('bphtb/pelayanan/simpan_pelayanan')}}" method="post" enctype="multipart/form-data" id="form-pelayanan">
                    @csrf
                    <h4>I. Identitas Pemohon :</h4><!--Tes-->
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                        <tr>
                            <td>Kriteria WAJIB PAJAK</td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="kriteria_wp" name="kriteria_wp" onchange="togglePemohon()">
                                        <option disabled>-- Perorangan/Badan --</option>
                                        <option value="0">Orang Pribadi</option>
                                        <option value="1">Badan</option>
                                    </select>
                                </div>
                                <div id="divnikpemohon" class="input-group">
                                    <label class="form-label">Nomor Induk Kependudukan (NIK) <span class="col-red">*</span></label>
                                    <div class="form-line">
                                        <input  type="text" style="text-transform:uppercase" class="form-control" id="nikpemohon" name="nikpemohon" onKeyPress="return isNumberKey(event);" placeholder="NIK Pemohon">
                                    </div>
                                </div>
                                <div id="divnpwppemohon" style="display:none">
                                    <label class="form-label">Nomor Pokok WAJIB PAJAK (NPWP) <span class="col-red">*</span></label>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input  type="text" style="text-transform:uppercase" class="form-control" id="npwppemohon" name="npwppemohon" onKeyPress="return isNumberKey(event);" placeholder="NPWP Pemohon">
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Nama WAJIB PAJAK <span class="col-red">*</span></th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="nama" id="nama" placeholder="Nama WAJIB PAJAK" maxlength="100" required>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Alamat WAJIB PAJAK <span class="col-red">*</span></th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="alamat" id="alamat" maxlength="200" placeholder="ALAMAT WAJIB PAJAK" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        RT <span class="col-red">*</span>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="rt" id="rt" onKeyPress="return isNumberKey(event);" maxlength="3" placeholder="RT WAJIB PAJAK" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        RW <span class="col-red">*</span>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="rw" id="rw" onKeyPress="return isNumberKey(event);" maxlength="3" placeholder="RW WAJIB PAJAK" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Provinsi <span class="col-red">*</span></td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="propinsi_wp" id="propinsi_wp" maxlength="50" placeholder="Provinsi WAJIB PAJAK" required>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kota/Kab. Adm <span class="col-red">*</span></td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="kabkot_wp" id="kabkot_wp" maxlength="50" placeholder="Kota/Kabupaten WAJIB PAJAK" required>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kecamatan <span class="col-red">*</span></td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="kecamatan_wp" id="kecamatan_wp" maxlength="50" placeholder="Kecamatan WAJIB PAJAK" required>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kelurahan <span class="col-red">*</span></td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="kelurahan_wp" id="kelurahan_wp" maxlength="50" placeholder="Kelurahan WAJIB PAJAK" required>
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
                            <th width="150">NPWPD (Nomor Pokok Wajib Pajak Daerah)</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="npwpd" id="npwpd" maxlength="50" placeholder="NPWPD" >
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">NOPD (Nomor Objek Pajak Daerah)</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nopd" id="nopd" maxlength="50" placeholder="NOPD" >
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Nomor Ketetapan Sebelumnya</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="no_ketetapan" id="no_ketetapan" maxlength="50" placeholder="NOMOR KETETAPAN/NOMOR SKPD" >
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Nama Objek Pajak <span style="color: red;">*</span></th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="nama_objek" id="nama_objek" maxlength="50" placeholder="Nama Objek Pajak" required>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Alamat Objek Pajak <span class="col-red">*</span></th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" style="text-transform:uppercase" class="form-control" name="alamat_objek" id="alamat_objek" maxlength="200" placeholder="Alamat Objek Pajak" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        RT Objek <span class="col-red">*</span>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="rt_objek" id="rt_objek" onKeyPress="return isNumberKey(event);" maxlength="3" placeholder="RT Objek Pajak" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        RW Objek <span class="col-red">*</span>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" style="text-transform:uppercase" class="form-control" name="rw_objek" id="rw_objek" onKeyPress="return isNumberKey(event);" maxlength="3" placeholder="RW Objek Pajak" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Provinsi Objek <span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="provinsi" name="provinsi" required>
                                        <option value="31">DKI JAKARTA</option>
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kota/Kab. Adm <span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="kabkot" name="kabkot" onchange="get_kecamatan();" required>
                                        <option   value =null  >--Pilih Kabupaten/Kota--</option>
                                        @foreach(list_kota() as $kd_dati2 => $nm_dati2)
                                        <option required="true" value="{{$kd_dati2}}" {{ ( $kd_dati2 == $selectedID) ? 'selected' : '' }} >{{$nm_dati2}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kecamatan <span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select required class="form-control show-tick" id="kecamatan" name="kecamatan" onchange="get_kelurahan();" >
                                        <option  required="true"  value=""  >--Pilih Kecamatan--</option>

                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kelurahan <span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="kelurahan" name="kelurahan" required>
                                        <option required="true"  value ="{{$kd_kel}}" {{ ( $kd_kel) ? 'selected' : '' }} selected="selected">--Pilih Kelurahan--</option>
                                    </select>
                                </div>
                            </td>
                        </tr>
                        </div>
                    </div>

                    

                    <h4>III. Pilih Jenis Pajak :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                        <tr>
                            <td>Jenis Pajak <span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                        <select name="jenispajakid" class="form-control show-tick" onchange="jenis_pajak_change_handler(this);" id="jenispajakid">
                                            <option selected value="">--- Pilih Jenis Pajak ---</option>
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

                    <h4>IV. Pilih Jenis Pelayanan :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                            <tr>
                                <td>Jenis Pelayanan <span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <select name="pelayananid" class="form-control show-tick" onchange="jenis_pelayanan_change_handler_new(this);" id="pelayananid" ></select>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </div>
                    </div>

                    <h4>V. Pilih Jenis Sub Pelayanan :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                            <tr>
                                <td>Jenis Sub Pelayanan <span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <select name="pelayanansubid" class="form-control show-tick" onchange="jenis_pelayanan_change_handler(this);" id="pelayanansubid" ></select>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </div>
                    </div>

                    <h4>VI. Data Pendukung</h4>
                    <hr>

                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                            <tr>
                                <td>Metode Penyampaian Data Pendukung<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <select id="metode-data-pendukung-id" name="jenis_dokumen" class="form-control show-tick" onchange="update_metode_penyampaian(this);">
                                            <option value="0">--- Pilih Metode Penyampaian Data Pendukung ---</option>
                                            <option value="1">Upload Dokumen</option>
                                            <option value="2">Kurir</option>
                                            </select>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </div>
                    <div class="col-red">
                         Format Formulir dapat diunduh pada <a target="_blank" href="https://bapenda.jakarta.go.id/publikasi" > Web Bapenda </a><br>
                         Dokumen harus dalam bentuk PDF dengan ukuran maksimal 1 MB  
                    </div>

              
                    <div class="row klasifikasi data-pendukung" id="data-pendukung"></div>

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

$('#nikpemohon').inputmask('9999999999999999');
$('#npwppemohon').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });

    function jenis_pajak_change_handler(obj) {
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `{{ url('ppat/get_list_layanan/${obj.value}') }}`,
            success: function(data) {
                
                let pelayananDropdown = $("#pelayananid");
                $('#data-pendukung').empty(); //bersihin html jenis dokumen
                
                pelayananDropdown.empty();
                pelayananDropdown.selectpicker('refresh');
                
                pelayananDropdown.append($("<option />").val("").text("--- Pilih Jenis Pelayanan ---"));
                //var y= $("#pelayananid").val();
                //alert(y);
                data.map((pelayanan) => {
                    pelayananDropdown.append($("<option />").val(pelayanan.id_jns_pajak+'|'+pelayanan.urut+'|'+pelayanan.id_jns_pelayanan).text(pelayanan.nama));
                });
                pelayananDropdown.selectpicker('refresh');
                //jenis_pelayanan_change_handler_new(obj);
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
            url: `{{ url('ppat/pelayanan/get_list_sub_layanan/${obj.value}') }}`,
            success: function(data) {
                let pelayananDropdown = $("#pelayanansubid");
                pelayananDropdown.selectpicker('refresh');
                $('#data-pendukung').empty(); //bersihin html jenis dokumen
                //$('#pelayanansubid').html(data);

                pelayananDropdown.empty();
                
                pelayananDropdown.append($("<option />").val("").text("--- Pilih Sub Jenis Pelayanan ---"));
                //alert(pelayananDropdown.append($("<option />").val("").text("--- Pilih Sub Jenis Pelayanan ---")))
                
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

    function update_metode_penyampaian(obj) {
        if (obj.value == 1) {
            add_dokumen_pelayanan(selectedSubPelayanan);
        } else if (obj.value == 2){
            add_alamat_pelayanan(selectedSubPelayanan);
        }
    }

    function add_alamat_pelayanan(obj) {
       // 2 API call, alamat + document
        var kd_dati2 = $('#kabkot').val();
        var kd_kecamatan = $('#kecamatan').val();
        var kd_kelurahan = $('#kelurahan').val();

        if (kd_kecamatan == '--Pilih Kecamatan--') {
            alert("Kecamatan Belum Dipilih");
            reset_data_pendukung();
            return false;
        }
        if (kd_kelurahan == '--Pilih kelurahan--') {
            alert("Kelurahan Belum Dipilih");
            reset_data_pendukung();
            return false;
        }

        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `{{url('ppat/pelayanan/get_kantor_pelayanan')}}`,
            data: { 
                kabkota: kd_dati2, 
                kecamatan: kd_kecamatan, 
                kelurahan: kd_kelurahan
            },
            success: function(kantor) {
                $('#data-pendukung').empty(); //bersihin html jenis dokumen
                let html = '';
                html += '<div class="col-xs-8">';
                html += '<p class="m-b-10 font-bold">Silakan kirim dokumen ke alamat berikut ini:</p>';
                html += '<p class="m-b-10 font-bold">'+ kantor.unitkerja +'</p>';
                html += '<p class="m-b-10 font-bold">'+ kantor.namalokasi +'</p>';
                html += '<p class="m-b-10 font-bold">'+ kantor.alamat +'</p>';
                html += '<p class="m-b-10 font-bold"> Telp: '+ kantor.telp +' Fax: ' + kantor.fax + '</p>';
                html += '</div>';
                html += '<div class="col-xs-4"></div>';
                html += '<div class="col-xs-8">';
                html += '<div class="col-red">';
                html += 'Format Formulir dapat diunduh pada <a target="_blank"  href="https://bprd.jakarta.go.id/2018/01/05/form-spop-sspd-sptpd-dan-formulir-pendaftaran-pajak-jakarta/" > Web Bapenda </a><br>';
                html += '</div>';
                html += '</div>';
                html += '<div class="col-xs-4"></div>';
                html += '<br><br>';
                $('#data-pendukung').append(html);
                $.ajax({
                    type: 'GET',
                    dataType: 'json',
                    url: `{{ url('wp/pelayanan/get_list_dokumen/${obj}') }}`,
                    success: function(data) {
                        for ( var i = 0; i < data.length; i++ ) {
                            html = '';
                            html += '<div class="row clearfix data-pendukung">';
                            html +=    '<div class="col-xs-8">';
                            html +=        '<p class="m-b-10 font-bold" style="margin-left: 5%"> '+ (+i + 1) + '. ' +data[i].dokumen+'</p>';
                            html +=        '<span id="filename-dokumen-pendukung'+data[i].dokumenid+'"> </span>';
                            html +=    '</div>';
                            html +='</div>';
                            $('#data-pendukung').append(html);
                        }
                    },
                    error: function(err) {
                        swal("Oops", `Gagal mengambil data jenis dokumen: ${err.responseJSON.message}`, 'error');
                    }
                });
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data kantor pelayanan: ${err.responseJSON.message}`, 'error');
            }
        });
    }

    // Old Change jenis_pelayananan
    function add_dokumen_pelayanan(obj) {
        console.log(obj, 'ini obj');
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `{{ url('ppat/pelayanan/get_list_dokumen/${obj}') }}`,
            success: function(data) {
                // console.log(data);
                $('#data-pendukung').empty(); //bersihin html jenis dokumen
                let html = '';
                html = '<div class="col-red">';
                html += 'Format Formulir dapat diunduh pada <a target="_blank"  href="https://bprd.jakarta.go.id/2018/01/05/form-spop-sspd-sptpd-dan-formulir-pendaftaran-pajak-jakarta/" > Web Bapenda </a><br>';
                html += 'Dokumen harus dalam bentuk PDF dengan ukuran maksimal 1 MB';
                html += '</div>';  
                html += '<br><br>';
                $('#data-pendukung').append(html);                
                const dataPendukung = data["pendukung"];
                const prevDataPendukung = data["prevDataPendukung"];
                const prevNoPermohonan = data["prevNoPermohonan"];
                const noUser = data["noUser"];
                for ( var i = 0; i < dataPendukung.length; i++ ) {
                    var $required = (dataPendukung[i].mandatory)==1 ? 'required' : '';
                    var $required_span = (dataPendukung[i].mandatory)==1 ? '<span class="col-red">*</span>' : '';
                    var $splj = (dataPendukung[i].link_dokumen) ? "(<a href='{{url('documents/"+dataPendukung[i].link_dokumen+"')}}' target='_blank'>"+dataPendukung[i].keterangan_dokumen+"</a>)" : "";
                    let prevDokumen = '';
                    let linkPrevDokumen = '';
                    let prevData = '';


                    if (prevDataPendukung[i] !== null && prevDataPendukung[i].lampiran_dokumen !== null) {
                        if (prevDataPendukung[i].lampiran_dokumen.includes("HCP://")) {
                            prevDokumen = prevDataPendukung[i].lampiran_dokumen.replace("HCP://", "");
                            linkPrevDokumen = `{{url('wp/pelayanan/download_dokumen/${prevDokumen}')}}`
                            prevData = `(<a href=${linkPrevDokumen} target='_blank'>"${prevDokumen}"</a>)`;
                        } else {
                            prevDokumen = prevDataPendukung[i].lampiran_dokumen;
                            linkPrevDokumen = `{{url('imagespelayanan/WP/${noUser}depepe/${prevNoPermohonan}/${prevDokumen}')}}`
                            prevData = `(<a href=${linkPrevDokumen} target='_blank'>"${prevDokumen}"</a>)`;
                        }
                    }

                    html = '';
                    html += '<div class="row clearfix data-pendukung">';
                    html +=    '<div class="col-xs-1">';
                    html +=        '<img src="{{ asset('images/no-image.jpg') }}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung'+dataPendukung[i].dokumenid+'" style="max-width: 60%; max-height: 60px; cursor: pointer;" onclick="upload_dokumen_pendukung('+dataPendukung[i].dokumenid+');">';
                    html +=        '<input type="file" name="imagedokumenpendukung'+dataPendukung[i].dokumenid+'" id="imagedokumenpendukung'+dataPendukung[i].dokumenid+'" style="display: none;" accept="image/*;capture=camera" '+$required+' />';
                    html +=    '</div>';
                    html +=    '<div class="col-xs-6">'
                    html +=        '<p class="m-b-10 font-bold"> '+dataPendukung[i].dokumen+' '+$required_span+' '+$splj+'</p>';
                    html +=        '<span id="filename-dokumen-pendukung'+dataPendukung[i].dokumenid+'"> </span>';
                    html +=    '</div>';
                    // html +=    '<div class="col-xs-3" />'
                    
                    if (prevDataPendukung !== null) {
                        html += '<div class="col-xs-3">';
                        html +=    '<div class="col-xs-1">'
                        html +=        '<label><input type="checkbox" class="filled-in" style="margin-left: 50%;left: 0px; opacity: 100" onclick="prev_dokumen_pendukung(this, '+ dataPendukung[i].dokumenid + ', \'' + prevDokumen +'\')" /></label>';
                        html +=    '</div>';
                        html +=    '<div class="col-xs-10">'
                        html +=        '<p class="m-b-8 font-bold col-red">Gunakan dokumen terdahulu ';
                        html +=        prevData !== "" ? prevData + "</p>" : "</p>";
                        html +=    '</div>';
                        // file downloader?
                    } else {
                        html += '<div class="col-xs-3">';
                        html +=    '<div class="col-xs-6">'
                        html +=        '<p class="m-b-8 font-bold col-red">Tidak ada dokumen terdahulu</p>';
                        html +=    '</div>';
                        html +='</div>';
                    }
                    html +='</div>';

                    $('#data-pendukung').append(html);
                }
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data jenis dokumen: ${err.responseJSON.message}`, 'error');
            }
        });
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
                //alert("masuk disini");
                //alert(data);
                $('#kecamatan').html(data);
                $('#kecamatan').selectpicker('refresh');
                //alert(data);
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
        var kd_kelurahan = $('#kelurahan').val();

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

                $('#kelurahan').selectpicker('refresh');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
    
    function upload_dokumen_pendukung(id) {
        $("#imagedokumenpendukung" + id).trigger("click");
        $("#imagedokumenpendukung" + id).change(function() {
            readURL(this, id)
        })
    }

    function prev_dokumen_pendukung(cb, id, doc) {
        if (cb.checked) {
            // remove required
            // $('#imagedokumenpendukung' + id).required = false; // doesnt work
            document.getElementById("imagedokumenpendukung" + id).required = false;
        } else {
            // add required
            // $('#imagedokumenpendukung' + id).required = true;
            document.getElementById("imagedokumenpendukung" + id).required = true;
        }
    }


    $(function() {
        // global variable
        var selectedSubPelayanan;
        document.getElementById("metode-data-pendukung-id").disabled = true;

        $('#tgl_penyerahan').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            clearButton: true,
            weekStart: 1,
            time: false
        });

        $('#nikpembeli').inputmask('99.99.99.999999.9999', { placeholder: '__.__.__.______.____' });
        $('#npwppembeli').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });

        $('#form-pelayanan').validate({
            ignore: "",
            highlight: function (input) {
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
            },
            submitHandler: function(form){
                var select_metode_penyampaian = $('#metode-data-pendukung-id').val();
                var kd_kecamatan = $('#kecamatan').val();
                if(kd_kecamatan == '--Pilih Kecamatan--' )
                {
                    $('#modal-alert').modal('show');
                    return false;
                }

                var kd_kelurahan = $('#kelurahan').val();
                if(kd_kelurahan == '--Pilih kelurahan--' )
                {
                    alert("Kelurahan Belum Dipilih");
                    $('#modal-alert').modal('show');
                    return false;
                }
                
                var sub_pelayanan = $('#pelayanansubid').val();
                if (sub_pelayanan == "") {
            
                alert("Jenis Pelayanan Sub Harap dipilih");
                $('#modal-alert').modal('show');
                return false;
                }

                var pelayanan = $('#pelayananid').val();
                if (pelayanan == "") {
            
                alert("Jenis Pelayanan Harus dipilih");
                $('#modal-alert').modal('show');
                return false;
                }

                var jenispajak = $('#jenispajakid').val();  
                if(jenispajak =="")
                {
                    alert("Jenis Pajak belum dipilih");
                    $('#modal-alert').modal('show');
                    return false;
                }
                $('#modal-loader').modal({backdrop: 'static', keyboard: false});
                form.submit();
            }
        });

        get_kecamatan();
        get_kelurahan();
    });

    function readURL(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                filename = $('#imagedokumenpendukung' + id).val();
                var parts = filename.split('.');
                var ext = parts[parts.length - 1];
                if (!isImage(ext)) {
                    alert('file yang di input tidak betul.')
                    $('#imagedokumenpendukung' + id).val('');
                    $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/no-image.jpg')}}");
                } else {
                    if (input.files[0].size > 1048576) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 1MB.", "error");
                    } else {
                        if (ext == 'xls' || ext == 'xlsx') {
                            $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/excel.png')}}");
                        } else if (ext == 'pdf') {
                            $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/pdf.png')}}");
                        } else {
                            $('#display-image-dokumen-pendukung' + id).attr('src', e.target.result);
                        }
                        filename = $('#imagedokumenpendukung' + id).val();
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
</script>
@endpush
