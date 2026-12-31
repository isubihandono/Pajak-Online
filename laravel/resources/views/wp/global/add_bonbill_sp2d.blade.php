@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-20">Formulir Tambah Permohonan Bonbill {{ucwords(request()->segment(2))}}</h1>
    </div>
</div>
@endsection

@php
$jenis_pajak = request()->segment(2);
@endphp

@section('content')
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                <h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
                <hr>
                <form action="{{ url('wp/'."$jenis_pajak".'/store_bonbill') }}" method="post" enctype="multipart/form-data"
                        id="form-pelayanan">
                        @csrf

                    
                   
                    <!-- Penjual -->
                    <div>
                        <div class="row">
                        
                            
                            <div class="col-md-8">
                                <div class="row">
                                    <label class="col-md-12 control-label">
                                        <h3>Pelayanan Baru</h3>
                                    </label>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label jenis_penjual">Jenis Pajak <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        
                                        <select name="jenispajakid" class="form-control show-tick" onchange="jenis_pajak_change_handler(this);" id="jenispajakid">
                                            @if(count($jenisPajak))
                                                @foreach($jenisPajak as $pajak)
                                                    <option value="{{$pajak->jns_pajak}}">{{$pajak->jns_pajak}} - {{$pajak->nama_pajak}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label jenis_penjual">Jenis Pelayanan <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <select name="pelayananid" class="form-control show-tick" id="pelayananid" onchange="jenis_pelayanan_change_handler_new(this);">
                                            <option value="">--- Pilih Jenis Pelayanan ---</option>
                                            @if(count($jenis_pelayanan))
                                                @foreach($jenis_pelayanan as $pelayanan)
                                                    <option value="{{$pelayanan->id_jns_pajak.'|'.$pelayanan->urut.'|'.$pelayanan->id_jns_pelayanan.'|'}}">{{$pelayanan->nama}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label jenis_penjual">Jenis Sub Pelayanan <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                        <select name="pelayanansubid" class="form-control show-tick"
                                            onchange="jenis_pelayanan_change_handler(this);"
                                            id="pelayanansubid">
                                            <option value="">--- Pilih Jenis Sub Pelayanan ---</option>
                                        </select>
                                    </div>   
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label jenis_penjual">Jenis Permohonan <span class="col-red">*</span></label>
                                    </div>
                                    <div class="col-md-8">
                                
                                        <select class="form-control" id="id_kolektif" name="id_kolektif">
                                            <option value="">--- Pilih Jenis Permohonan ---</option>
                                        
                                            @if(count($ref_jns_permohonan))
                                                @foreach($ref_jns_permohonan as $key => $val)
                                                    <option value="{{$key}}">{{$val}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>

                        
                        </div>
                    </div>
                    <hr>

                

                    <!-- OBJEK PAJAK -->
                    <div>
                        <div class="row">
                            <label class="col-md-12 control-label">
                                <h3>Objek Pajak</h3>
                            </label>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label kawasan">Nopd  <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-6">
                                <input type="text" 
                                    class="form-control only-number" name="nopd" id="nopd"
                                    maxlength="50" placeholder="NOPD"
                                    onKeyPress="return isNumberKey(event);" >
                            </div>
                            <a href="javascript:void(0)" class="btn btn-primary text-white" onClick="cek_nopd()" ><i class="fa fa-search"></i> Cek</a>&emsp;
                            <div>
                                <div class="loader" style= "display:none;">
                                    <img src="{{ asset('images/loader.gif') }}">
                                </div>
                            </div>&emsp;
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Nama Objek Pajak <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" style="text-transform:uppercase" class="form-control"
                                    name="nama_objek" id="nama_objek" maxlength="50"
                                    readonly>
                            </div>
                        </div>

                       

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Kawasan  <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="kawasan" id="kawasan" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Jalan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="jalan" id="jalan" readonly required>
                            </div>
                        </div>

                        <div class="row clearfix">
                            <div class="col-xs-4    ">
                                
                            </div>
                            <div class="col-xs-2">
                                <label class="form-label">Blok/No</label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="blok_objek" id="blok_objek"  maxlength=10 readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-2">
                                <label class="form-label">RT. <span class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="rtwp" id="rtwp" maxlength=3 readonly required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-2">
                                <label class="form-label">RW. <span class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="rwwp" id="rwwp" maxlength=3 readonly required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                    </div>
                    <hr>
                    
                    <!-- SUBJEK PAJAK -->
                    <div>
                
                        <div class="row">
                            <label class="col-md-12 control-label">
                                <h3>Subjek Pajak</h3>
                            </label>
                        </div>
                
                        <!--
                        <div class="form-group row">
                            <div class="col-md-4">
                                <label class="form-label">Jenis  <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                @if(count($ref_jns_identitas))
                                    @foreach($ref_jns_identitas as $key => $val)
                                    <input type="radio" id="{{$key}}" name="jenis_identitas" value="{{$val}}"> 
                                    <label for="{{$key}}">{{$val}}</label> &emsp;
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        -->

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">NPWPD  <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="npwpd" id="npwpd" maxlength=50 readonly required>
                            </div>
                            
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Nama <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="nama_wp" id="nama_wp" readonly required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Alamat <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="alamat_wp" id="alamat_wp" readonly required>
                            </div>
                        </div>

            
                    </div>
                    <hr>

                     <!-- Input Bonbill -->
                    <div>
                        <div class="row">
                            <label class="col-md-12 control-label">
                                <h3>Input Bonbill</h3>
                            </label>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label jalan">Jumlah Nomor diminta <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-6">
                                <input type="text" 
                                    class="form-control only-number" name="permintaan_no"
                                    id="permintaan_no" placeholder="Jumlah Nomor diminta"
                                    onKeyPress="return isNumberKey(event);"
                                >
                            </div>
                        </div>
                    </div>

                   
                    <hr>
                    <div>
                        <div class="row">
                            <label class="col-md-12 control-label">
                                <h3>Berkas</h3>
                            </label>
                        </div>

                        <div class="row klasifikasi">
                            <div class="col-md-12" style="margin-top: 9px;">
                                <tr>
                                    <td>Metode Penyampaian Data Pendukung <span class="col-red">*</span></td>
                                    <td>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <select id="metode-data-pendukung-id" name="jenis_dokumen"
                                                    class="form-control show-tick"
                                                    onchange="update_metode_penyampaian(this);">
                                                    <option value="0">--- Pilih Metode Penyampaian Data Pendukung ---
                                                    </option>
                                                    <option value="1" selected>Upload Dokumen</option>                                               
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </div>

                        
                            <div class="col-red col-md-12">
                                Dokumen harus dalam bentuk PDF dengan ukuran maksimal 1 MB
                            </div>

                            <div class="col-md-12">
                                <div class="klasifikasi data-pendukung" id="data-pendukung"></div>
                            </div>

                            <div class="col-md-12">
                                <div class="col-md-3">
                                    <p class="font-bold">Syarat dan Ketentuan</p>
                                </div>
                                <div class="col-md-9 col-sm-12">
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
                                    <input type="checkbox" name="agree" class="filled-in" id="agree" required>
                                    <label for="agree">Saya setuju dengan pernyataan diatas <span
                                            style="color: red;">*</span></label>
                                </div>
                            </div>
                            <div class="col-red col-md-12">
                                <p>Catatan:</p>
                                <ul style="list-style: none;">
                                    <li>1. * Wajib diisi</li>
                                    <li>2. Surat Pernyataan dilengkapi dengan materai</li>

                                </ul>
                            </div>
                            <hr>

                          
                    </div>
                   
                    <a class="btn btn-lg bg-red waves-effect" href="{{ url('wp/'."$jenis_pajak".'/tambah-bonbill') }}">KEMBALI</a>
                    <input id="submit" type="submit" name="submit" class="btn btn-lg bg-blue waves-effect pull-right"
                        value="Simpan">
                    

                   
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
                <img src="{{ asset('images/loader.gif') }}"><br>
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
                <img src="{{ asset('images/warning.png') }}"><br>
                <h3>Perhatian!</h3>
                <p>"Kolom bertanda (<span class="col-red">*</span>) harus diisi!"</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect"
                    data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
<!-- #END# Basic Examples -->
@endsection

@push('style')
    <!-- Bootstrap Select Css -->
    <link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
    <!-- DateTime Picker -->
    <link
        href="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
        rel="stylesheet">
@endpush

@push('script')
    <!-- Input Mask Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
    <!-- Select Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
    <!-- Validation Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-validation/jquery.validate.js"></script>
    <script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
    <!-- Moment Plugin JS -->
    <script src="{{ asset('template/adminbsb') }}/plugins/momentjs/moment.js"></script>
    <!-- DateTime Picker -->
    <script
        src="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js">
    </script>
    <!-- Validation Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-validation/jquery.validate.js"></script>
    <script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>


<script type="text/javascript">
        $('#npwpd').inputmask('999.999.999.9-999.999', {
            placeholder: '___.___.___._-___.___'
        });
        $('#nopd').inputmask('99-99-999-999-99-99-9999', {
            placeholder: '__-__-___-___-__-__-____'
        });

        Inputmask.extendAliases({
            pesos: {
                        prefix: "",
                        groupSeparator: ".",
                        alias: "numeric",
                        placeholder: "",
                        autoGroup: true,
                        digits: 0,
                        digitsOptional: false,
                        clearMaskOnLostFocus: false
                    }
            });
        $("#permintaan_no").inputmask({ 
            alias : "pesos",
            removeMaskOnSubmit: true
        });
       
           
        
       
       
        var noImage = "{{ asset('images/no-image.jpg') }}";

        function jenis_pajak_change_handler(obj) {
            $.ajax({
                type: 'GET',
                dataType: 'json',
                url: `{{ url('wp/pelayanan/get_list_layanan/${obj.value}?addMode') }}`,
                success: function(data) {
                    let pelayananDropdown = $("#pelayananid");
                    $('#data-pendukung').empty(); //bersihin html jenis dokumen

                    pelayananDropdown.empty();
                    pelayananDropdown.selectpicker('refresh');

                    pelayananDropdown.append($("<option />").val("").text("--- Pilih Jenis Pelayanan ---"));
                    
                    data.map((pelayanan) => {
                        pelayananDropdown.append($("<option />").val(pelayanan.id_jns_pajak + '|' +
                            pelayanan.urut + '|' + pelayanan.id_jns_pelayanan).text(pelayanan
                            .nama));
                    });
                    pelayananDropdown.selectpicker('refresh');
                    
                },
                error: function(err) {
                    swal("Oops", `Gagal mengambil data jenis layanan: ${err.responseJSON.message}`, 'error');
                }
            });
            reset_data_pendukung();
        }

        function jenis_pelayanan_change_handler_new(obj) {
            let jnsPelayanan = $("#pelayananid").val();
            // $('#presentase').hide();
            // if (jnsPelayanan === '14|7|14007|'){
            //     $('#presentase').show();
            // } else {
            //     $('#presentase').hide();
            // };
            $.ajax({
                type: 'GET',
                dataType: 'json',
                url: `{{ url('wp/pelayanan/get_list_sub_layanan/${obj.value}') }}`,
                success: function(data) {
                    let pelayananDropdown = $("#pelayanansubid");
                    pelayananDropdown.selectpicker('refresh');
                    $('#data-pendukung').empty(); //bersihin html jenis dokumen
                    //$('#pelayanansubid').html(data);

                    pelayananDropdown.empty();

                    pelayananDropdown.append($("<option />").val("").text("--- Pilih Jenis Sub Pelayanan ---"));
                    //alert(pelayananDropdown.append($("<option />").val("").text("--- Pilih Sub Jenis Pelayanan ---")))

                    data.map((pelayanan) => {
                        if(pelayanan.urut_detail_pelayanan == 0){
                            pelayananDropdown.append($("<option />").val(pelayanan.id_jns_pelayanan + '|' +
                                pelayanan.urut_detail_pelayanan + '|' + pelayanan.id_jns_pajak +
                                '|' + pelayanan.urut + '|' + pelayanan.id_jns_pelayanan_det).text(
                                pelayanan.nm_pelayanan_detail));
                        }
                    });
                    pelayananDropdown.selectpicker('refresh');
                },
                error: function(err) {
                    swal("Oops", `Gagal mengambil data jenis Sub layanan: ${err.responseJSON.message}`,
                        'error');
                }
            });
            reset_data_pendukung();
        }

        function jenis_pelayanan_change_handler(obj) {

          
         
            $('#metode-data-pendukung-id').removeAttr('disabled');
            selectedSubPelayanan = obj.value;
            subPelSelected = obj.value.split("|").pop();
            idPelayanan = $('#pelayananid').val().split("|").pop();
            reset_data_pendukung();
            $('#metode-data-pendukung-id').selectpicker('refresh')
        }

        function reset_data_pendukung() {
            // reset to default, just in case user update the list again
            $("#metode-data-pendukung-id").val("1").change();
            $('#data-pendukung').empty();
        }

        var isDokNew = false;
        function update_metode_penyampaian(obj) {
            if (obj.value == 1) {
                isDokNew = true;
                add_dokumen_pelayanan(selectedSubPelayanan);
                $('#buttonDoc').show();
            } 
            // else if (obj.value == 2) {
            //     isDokNew = true;
            //     add_alamat_pelayanan(selectedSubPelayanan);
            //     $('#buttonDoc').hide();
            // }
        }

        function loadDoc(){
            isDokNew = false;
            edit_dokumen_pelayanan(selectedSubPelayanan);
        }

      
        // Old Change jenis_pelayananan
        function add_dokumen_pelayanan(obj) {
            $.ajax({
                type: 'GET',
                dataType: 'json',
                url: `{{ url('wp/pelayanan/get_list_dokumen/${obj}') }}`,
                
                success: function(data) {
                    $('#data-pendukung').empty(); //bersihin html jenis dokumen
                    let html = '';
                    html += '<br><br>';
                    $('#data-pendukung').append(html);
                    const dataPendukung = data["pendukung"];
                    const prevDataPendukung = data["prevDataPendukung"];
                    const prevNoPermohonan = data["prevNoPermohonan"];
                    const noUser = data["noUser"];
                    for (var i = 0; i < dataPendukung.length; i++) {
                        var $required = (dataPendukung[i].mandatory) == 1 ? 'required' : '';
                        var $required_span = (dataPendukung[i].mandatory) == 1 ?
                            '<span class="col-red">*</span>' : '';
                        var $splj = (dataPendukung[i].link_dokumen) ?
                            "(<a href='{{ url('documents/"+dataPendukung[i].link_dokumen+"') }}' target='_blank'>" +
                            dataPendukung[i].keterangan_dokumen + "</a>)" : "";
                        var $template = (dataPendukung[i].flag_download) == 1 ?
                        "(<a href='{{ url('documents/') }}/"+dataPendukung[i].file_download+"' target='_blank'>" +
                        "Unduh Template Disini" + "</a>)" : "";
                        let prevDokumen = '';
                        let linkPrevDokumen = '';
                        let prevData = '';
                        // alert(dataPendukung[i].file_download);

                        if (prevDataPendukung !== null) {
                            if (prevDataPendukung[i] && prevDataPendukung[i].lampiran_dokumen !== null) {
                                if (prevDataPendukung[i].lampiran_dokumen.includes("HCP://")) {
                                    prevDokumen = prevDataPendukung[i].lampiran_dokumen.replace("HCP://", "");
                                    linkPrevDokumen =
                                        `{{ url('wp/pelayanan/download_dokumen/${prevDokumen}') }}`
                                    prevData =
                                        `(<a href=${linkPrevDokumen} target='_blank'>"${prevDokumen}"</a>)`;
                                } else {
                                    prevDokumen = prevDataPendukung[i].lampiran_dokumen;
                                    linkPrevDokumen =
                                        `{{ url('imagespelayanan/WP/${noUser}depepe/${prevNoPermohonan}/${prevDokumen}') }}`
                                    prevData =
                                        `(<a href=${linkPrevDokumen} target='_blank'>"${prevDokumen}"</a>)`;
                                }
                            }

                        }

                        html = '';
                        html += '<div class="row clearfix data-pendukung">';
                        html += '<div class="col-xs-1">';
                        html +=
                            '<img src="{{ asset('images/no-image.jpg') }}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung' +
                            dataPendukung[i].dokumenid +
                            '" style="max-width: 60%; max-height: 60px; cursor: pointer;" onclick="upload_dokumen_pendukung(' +
                            dataPendukung[i].dokumenid + ');">';
                        html += '<input type="file" name="imagedokumenpendukung' + dataPendukung[i].dokumenid +
                            '" id="imagedokumenpendukung' + dataPendukung[i].dokumenid +
                            '" style="display: none;" accept="image/*;capture=camera" ' + $required + ' />';
                        html += '</div>';
                        html += '<div class="col-xs-6">'
                        
                        html += '<p class="m-b-10 font-bold"> ' + dataPendukung[i].dokumen + ' ' +
                            $required_span + ' ' + $template + '</p>';
                        html += '<span id="filename-dokumen-pendukung' + dataPendukung[i].dokumenid +
                            '"> </span>';
                        html += '</div>';
                        // html +=    '<div class="col-xs-3" />'

                        html += '</div>';

                        $('#data-pendukung').append(html);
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
            })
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


            $('#form-pelayanan').validate({
                ignore: "",
                highlight: function(input) {
                    $(input).parents('.form-line').addClass('error');
                },
                unhighlight: function(input) {
                    $(input).parents('.form-line').removeClass('error');
                },
                errorPlacement: function(error, element) {
                    $(element).parents('.input-group').append(error);
                    $(element).parents('.form-group').append(error);
                },
                invalidHandler: function(event, validator) {
                    $('#modal-alert').modal('show');
                },
                submitHandler: function(form,event) {
                    // event.preventDefault();
                    var select_metode_penyampaian = $('#metode-data-pendukung-id').val();

                    var jenispajak = $('#jenispajakid').val();
                    if (jenispajak == "") {
                        alert("Jenis Pajak belum dipilih");
                        $('#modal-alert').modal('show');
                        return false;
                    }

                    var pelayanan = $('#pelayananid').val();
                    if (pelayanan == "") {

                        alert("Jenis Pelayanan Harus dipilih");
                        $('#modal-alert').modal('show');
                        return false;
                    }

                    var sub_pelayanan = $('#pelayanansubid').val();
                    if (sub_pelayanan == "") {

                        alert("Jenis Pelayanan Sub Harap dipilih");
                        $('#modal-alert').modal('show');
                        return false;
                    }

                    var id_kolektif = $('#id_kolektif').val();
                    if (id_kolektif == "") {

                        alert("Jenis Permohonan Harus dipilih");
                        $('#modal-alert').modal('show');
                        return false;
                    }

                    // id_kolektif

                    // var masa_pajak = $('#masa_pajak').val();
                    // if (masa_pajak == "") {
                    //     alert("Masa Pajak Belum Dipilih");
                    //     $('#modal-alert').modal('show');
                    //     return false;
                    // }

                    // var tahun_pajak = $('#tahun_pajak').val();
                    // if (tahun_pajak == "") {
                    //     alert("Tahun Pajak Belum Dipilih");
                    //     $('#modal-alert').modal('show');
                    //     return false;
                    // }

                    var permintaan_no = $('#permintaan_no').val();
                   
                    if (permintaan_no == "") {
                        alert("Permintaan No Belum Dipilih");
                        $('#modal-alert').modal('show');
                        return false;
                    }

                    
                    if (parseInt(permintaan_no) > 1000000) {
                        alert("Permintaan No Tidak Boleh lebih dari 1.000.000");
                        return false;
                    }

                    // if(isDokNew)
                    //     $("#prevDocument").val("");
                    // else
                    //     $("#prevDocument").val(JSON.stringify(prevDocument));
                        
                    form.submit();
                }
            });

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
                        $('#display-image-dokumen-pendukung' + id).attr('src', noImage);
                    } else {
                        if (input.files[0].size > 1048576) {
                            swal("Perhatian", "File yang di input tidak boleh lebih dari 1MB.", "error");
                        } else {
                            if (ext == 'xls' || ext == 'xlsx') {
                                $('#display-image-dokumen-pendukung' + id).attr('src',
                                    "{{ asset('images/excel.png') }}");
                            } else if (ext == 'pdf') {
                                $('#display-image-dokumen-pendukung' + id).attr('src',
                                    "{{ asset('images/pdf.png') }}");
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

        function isNumberKey(evt) {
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

        // Cek NPWP
        function cek_npwp(){
            let npwp = $('#npwppemohon').val();
            let jenis_pajak = '{{request()->segment(2)}}';
          
            $.ajax({
                type: 'GET',
                dataType: 'json',
                url: `{{ url('wp/`+ jenis_pajak +`/check_npwp') }}/` + npwp ,
                success: function(data) {
                    
                    $('#loader-npwp').hide()
                    $('#nama').val(data.nama);
                    $('#alamat').val(data.alamat);
                    $('#rt').val(data.rt);
                    $('#rw').val(data.rw);
                   
                },
                error: function(err) {
                    $('#loader-npwp').hide()
                    swal("Oops", `NPWP yang Anda input invalid: ${err.responseJSON.message}`, 'error');
                }
            });
        }

        // Cek nopd
        function cek_nopd(){
          
            let nopd = $('#nopd').val();
            let jenis_pajak = '{{request()->segment(2)}}';

           
            $('.loader').show();
            $.ajax({
                type: 'GET',
                dataType: 'json',
                url: `{{ url('wp/`+ jenis_pajak +`/check_nopd') }}/` + nopd ,
                success: function(data) {

                    
                    if(data.id_status != '90025001'){
                        swal("Oops", `NOPD ` + data.nm_lookup , 'error');
                        $('#npwpd').val('');
                        $('#nama_wp').val('');
                        $('#alamat_wp').val('');
                    
                        $('#nama_objek').val('');
                        $('#kawasan').val('');
                        $('#jalan').val('');
                        $('#blok_objek').val('');
                        $('#rtwp').val('');
                        $('#rwwp').val('');
                        return false;
                    }

                    let jenispajak = $('#jenispajakid').val();
                    if (jenispajak != data.jns_pajak) {
                        swal("Oops", `NOPD Tidak sesuai dengan jenis Pajak yang dipilih `, 'error');
                        return false;
                    }

                    $('.loader').hide();
                    $('#npwpd').val(data.npwpd_new);
                    $('#nama_wp').val(data.nama);
                    $('#alamat_wp').val(data.alamat);
                   
                    $('#nama_objek').val(data.nama_op);
                    $('#kawasan').val(data.kawasan ? data.kawasan : '-' );
                    $('#jalan').val(data.jalan);
                    $('#blok_objek').val(data.blok_no);
                    $('#rtwp').val(data.rt);
                    $('#rwwp').val(data.rw);
                   
                },
                complete: function(){
                    $('.loader').hide();
                },
                error: function(err) {
                    $('.loader').hide();
                    swal("Oops", `NOPD yang Anda input invalid: ${err.responseJSON.message}`, 'error');

                    $('#npwpd').val('');
                    $('#nama_wp').val('');
                    $('#alamat_wp').val('');
                   
                    $('#nama_objek').val('');
                    $('#kawasan').val('');
                    $('#jalan').val('');
                    $('#blok_objek').val('');
                    $('#rtwp').val('');
                    $('#rwwp').val('');
                }
            });
        }
       

</script>
@endpush
