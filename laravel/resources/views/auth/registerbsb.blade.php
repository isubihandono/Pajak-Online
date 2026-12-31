@extends('layouts.registerbsb')
@section('title', 'DAFTAR')
@section('content')
<div class="signup-box">
    <div class="card" style="border-radius: 20px;">
        @include('common.status')
        @include('common.errors')
        <div class="body">
            <div class="logo text-center">
                <img src="{{ asset('assets/LOGO BAPENDA-01.png') }}" height="80%" width="50%">
            </div>
            <ul class="nav nav-tabs tab-nav-right text-center" role="tablist">
                <li role="presentation" class="active" style="width: 50%;"><a href="#home" data-toggle="tab">Input data Dibawah untuk menerima E-SPPT<br>(Perorangan / Badan / Bendaharawan)</a></li>
                <li role="presentation" style="width: 50%;"><a href="#profile" data-toggle="tab">PPAT<br>(Pejabat Pembuat Akta Tanah)</a></li>
            </ul>
            <!-- Tab panes -->
            <div class="tab-content">
                <div role="tabpanel" class="tab-pane fade in active" id="home">
                    <form id="register_wp" method="POST" action="{{url('/register')}}">
                        @csrf
                        <div class="input-group">
                            <input name="jeniswp" onchange="showFormWP();" type="radio" id="perorangan" class="with-gap radio-col-green" value="1" />
                            <label for="perorangan">Perorangan</label>
                            <input name="jeniswp" onchange="showFormWP();" type="radio" id="badan" class="with-gap radio-col-red" value="2" />
                            <label for="badan">Badan Usaha / Bendaharawan</label>
                        </div>
                        <div id="formWP">
                        </div>
                        <label class="form-label">Nama Lengkap <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="nama" id="wp-nama" placeholder="Nama Lengkap" required readonly="readonly" style="padding: 10px;">
                                <input type="hidden" name="alamat" id="wp-alamat">
                                <input type="hidden" name="provinsi" id="wp-provinsi">
                                <input type="hidden" name="kabkot" id="wp-kabkot">
                                <input type="hidden" name="kecamatan" id="wp-kecamatan">
                                <input type="hidden" name="kelurahan" id="wp-kelurahan">
                                <input type="hidden" name="kdpos" id="wp-kdpos">
                                <input type="hidden" name="rt" id="wp-rt">
                                <input type="hidden" name="rw" id="wp-rw">
                            </div>
                        </div>
                        <label class="form-label">Nomor Telepon</label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="telp" value="{{old('telp')}}" id="wp-telp" placeholder="Nomor Telepon" style="padding: 10px;">
                            </div>
                        </div>
                        <label class="form-label">Nomor Handphone <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="nohp" value="{{old('nohp')}}" id="wp-nohp" placeholder="Nomor Handphone" required style="padding: 10px;">
                            </div>
                        </div>
                        <label class="form-label">Alamat Email <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="alamatemail" value="{{old('alamatemail')}}" id="wp-alamatemail" placeholder="Alamat Email" required style="padding: 10px;">
                            </div>
                        </div>
                        <label class="form-label">Password <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="password" class="form-control" name="password" minlength="6" placeholder="Password" required style="padding: 10px;">
                            </div>
                        </div>
                        <label class="form-label">Konfirmasi Password <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="password" class="form-control" name="password_confirmation" minlength="6" placeholder="Konfirmasi Password" required style="padding: 10px;">
                            </div>
                        </div>
                        <label class="form-label">Ketentuan <span class="col-red">*</span></label>
                        <div style="height: 200px; overflow-y: scroll; font-size: 11px; text-align: justify; padding: 10px;">
                            <p>
                                BERDASARKAN PERMOHONAN AKUN PAJAK ONINE YANG SAYA AJUKAN DAN DATA/INFORMASI/ KETERANGAN YANG TELAH SAYA ISI SERTA JELASKAN DALAM FORMULIR REGISTRASI APLIKASI PAJAK ONLINE (UNTUK SELANJUTNYA DISEBUT SEBAGAI DATA), MAKA DENGAN INI SAYA MENYATAKAN SEBAGAI BERIKUT: <br>
                                <ol>
                                    <li>BAHWA SAYA MEMBERIKAN DATA DALAM KEADAAN SEHAT JASMANI DAN ROHANI DAN TIDAK DALAM KONDISI DIPAKSA;</li>
                                    <li>BAHWA SAYA ADALAH ORANG YANG BERHAK DAN BERWENANG DALAM MEMBERIKAN DATA;</li>
                                    <li>BAHWA DATA ADALAH BENAR DAN SAH DAN DAPAT DIPERTANGGUNGJAWABKAN KEBENARAN DAN KESAHIANNYA;</li>
                                    <li>BAHWA OBJEK PAJAK YANG DIMOHONKAN TIDAK ADA PERMASALAHAN DAN TIDAK DALAM SENGKETA KEPEMILIKAN DENGAN PIHAK MANAPUN, BAIK SENGKETA TERHADAP SUBYEK PEMEGANG HAK, MAUPUN OBYEK HAK, TANDA-TANDA BATAS ATAU TANAMAN/BANGUNAN YANG ADA DIATAS OBJEK PAJAK TERSEBUT;</li>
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
                        <div class="form-group">
                            <input type="checkbox" name="terms" id="terms" class="filled-in chk-col-red">
                            <label for="terms">Saya setuju dengan syarat dan ketentuan diatas.</label>
                        </div>
                        <button class="btn btn-block btn-lg bg-blue waves-effect" type="submit" style="border-radius: 10px;">DAFTAR</button>

                        <div class="m-t-25 m-b--5 align-center">
                            <a href="{{url('/login')}}"><em>Sudah Punya Akun?</em></a>
                        </div>

                        <div>
                            <span class="col-red">*</span>) Wajib Diisi.
                        </div>
                    </form>
                </div>
                <div role="tabpanel" class="tab-pane fade" id="profile">
                    <form id="register_ppat" method="POST" action="ppat/register">
                        @csrf
                        <label class="form-label">Nomor Induk Kependudukan (NIK) <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="nik" onchange="checkPPAT();" id="ppat-nik" placeholder="Nomor Induk Kependudukan (NIK)" required style="padding: 10px;">
                            </div>
                            <label id="ppat-nik-error" class="error" for="ppat-nik" style="display: none;"></label>
                        </div>
                        <label class="form-label">Nomor Pokok Wajib Pajak (NPWP) <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="npwp" onchange="checkPPAT();" id="ppat-npwp" placeholder="Nomor Pokok Wajib Pajak (NPWP)" required style="padding: 10px;">
                            </div>
                            <label id="ppat-npwp-error" class="error" for="ppat-npwp" style="display: none;"></label>
                        </div>
                        <label class="form-label">Nama Lengkap <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="nama" id="ppat-nama" placeholder="Nama Lengkap" required readonly="readonly" style="padding: 10px;">
                                <input type="hidden" name="alamat" id="ppat-alamat">
                                <input type="hidden" name="provinsi" id="ppat-provinsi">
                                <input type="hidden" name="kabkot" id="ppat-kabkot">
                                <input type="hidden" name="kecamatan" id="ppat-kecamatan">
                                <input type="hidden" name="kelurahan" id="ppat-kelurahan">
                                <input type="hidden" name="kdpos" id="ppat-kdpos">
                                <input type="hidden" name="rt" id="ppat-rt">
                                <input type="hidden" name="rw" id="ppat-rw">
                            </div>
                        </div>
                        <label class="form-label">Nama Lengkap <small>(sesuai BPN)</small> <span class="col-red">*</span></label>
                        <div class="input-group">
                            <select class="form-control show-tick" id="ppat-nama_bpn_select" name="no_id" onchange="fillData();" required>
                                <option disabled>-- Masukkan NIK / NPWP terlebih dahulu --</option>
                            </select>
                            <img src="{{asset('images/loads.gif')}}" id="loadppat" style="display: none;">
                            <label id="ppat-bpn-error" class="error" for="ppat-bpn" style="display: none;"></label>
                            <input type="hidden" name="nama_bpn" id="ppat-nama_bpn">
                        </div>
                        <label class="form-label">Nomor SK BPN <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="no_sk" id="ppat-no_sk" placeholder="Nomor SK BPN" required readonly="readonly" style="padding: 10px;">
                            </div>
                        </div>
                        <label class="form-label">Alamat Kantor <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="alamat_kantor" id="ppat-alamat_kantor" placeholder="Alamat Kantor" required readonly="readonly" style="padding: 10px;">
                            </div>
                        </div>
                        <label class="form-label">Wilayah Tugas <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="wilayah_tugas" id="ppat-wilayah_tugas" placeholder="Wilayah Tugas" required readonly="readonly" style="padding: 10px;">
                            </div>
                        </div>
                        <label class="form-label">Nomor Telepon</label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="telp" value="{{old('telp')}}" id="ppat-telp" placeholder="Nomor Telepon" style="padding: 10px;">
                            </div>
                        </div>
                        <label class="form-label">Nomor Handphone <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="nohp" value="{{old('nohp')}}" id="ppat-nohp" placeholder="Nomor Handphone" required style="padding: 10px;">
                            </div>
                        </div>
                        <label class="form-label">Alamat Email <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="text" class="form-control" name="alamatemail" value="{{old('alamatemail')}}" id="ppat-alamatemail" placeholder="Alamat Email" required style="padding: 10px;">
                            </div>
                        </div>
                        <label class="form-label">Password <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="password" class="form-control" name="password" id="password-ppat" minlength="6" placeholder="Password" required style="padding: 10px;">
                            </div>
                        </div>
                        <label class="form-label">Konfirmasi Password <span class="col-red">*</span></label>
                        <div class="input-group">
                            <div class="form-line">
                                <input type="password" class="form-control" name="password_confirmation" minlength="6" placeholder="Konfirmasi Password" required style="padding: 10px;">
                            </div>
                        </div>
                        <label class="form-label">Ketentuan <span class="col-red">*</span></label>
                        <div style="height: 200px; overflow-y: scroll; font-size: 11px; text-align: justify;padding: 10px;">
                            <p>
                                BERDASARKAN PERMOHONAN AKUN PAJAK ONINE YANG SAYA AJUKAN DAN DATA/INFORMASI/ KETERANGAN YANG TELAH SAYA ISI SERTA JELASKAN DALAM FORMULIR REGISTRASI APLIKASI PAJAK ONLINE (UNTUK SELANJUTNYA DISEBUT SEBAGAI DATA), MAKA DENGAN INI SAYA MENYATAKAN SEBAGAI BERIKUT: <br>
                                <ol>
                                    <li>BAHWA SAYA MEMBERIKAN DATA DALAM KEADAAN SEHAT JASMANI DAN ROHANI DAN TIDAK DALAM KONDISI DIPAKSA;</li>
                                    <li>BAHWA SAYA ADALAH ORANG YANG BERHAK DAN BERWENANG DALAM MEMBERIKAN DATA;</li>
                                    <li>BAHWA DATA ADALAH BENAR DAN SAH DAN DAPAT DIPERTANGGUNGJAWABKAN KEBENARAN DAN KESAHIANNYA;</li>
                                    <li>BAHWA OBJEK PAJAK YANG DIMOHONKAN TIDAK ADA PERMASALAHAN DAN TIDAK DALAM SENGKETA KEPEMILIKAN DENGAN PIHAK MANAPUN, BAIK SENGKETA TERHADAP SUBYEK PEMEGANG HAK, MAUPUN OBYEK HAK, TANDA-TANDA BATAS ATAU TANAMAN/BANGUNAN YANG ADA DIATAS OBJEK PAJAK TERSEBUT;</li>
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
                        <div class="form-group">
                            <input type="checkbox" name="terms_ppat" id="terms_ppat" class="filled-in chk-col-red">
                            <label for="terms_ppat">Saya setuju dengan syarat dan ketentuan diatas.</label>
                        </div>

                        <button class="btn btn-block btn-lg bg-blue waves-effect" type="submit" style="border-radius: 10px;">Daftar</button>

                        <div class="m-t-25 m-b--5 align-center">
                            <a href="{{url('/login')}}"><em>Sudah Punya Akun?</em></a>
                        </div>

                        <div>
                            <span class="col-red">*</span>) Wajib Diisi.
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<script type="text/javascript">
    $('#register_wp').validate({
        rules: {
            'terms': {
                required: true
            },
            'password_confirmation': {
                equalTo: '[name="password"]'
            },
            'alamatemail': 'email'
        },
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
        }
    });

    $('#register_ppat').validate({
        rules: {
            'terms_ppat': {
                required: true
            },
            'password_confirmation': {
                equalTo: '[id="password-ppat"]'
            },
            'alamatemail': 'email'
        },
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
        }
    });

    $(function() {
        showFormWP();
        $('#ppat-nik').inputmask('9999999999999999', { placeholder: '________________' });
        $('#ppat-npwp').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });
    });

    function showFormWP() {
        $('#wp-nama').val('');
        var html = '<label class="form-label">Wilayah <span class="col-red">*</span></label>'+
                    '<div class="input-group">'+
                        '<select class="form-control show-tick" id="wp-wilayah" name="wilayah" onchange="checkData();">'+
                            '<option disabled>-- Pilih Wilayah --</option>'+
                            '<option value="injakarta">Dalam Jakarta</option>'+
                            '<option value="outjakarta">Luar Jakarta</option>'+
                        '</select>'+
                    '</div>'+
                    '<label class="form-label">Nomor Induk Kependudukan (NIK) <span class="col-red">*</span></label>'+
                    '<div class="input-group">'+
                        '<div class="form-line">'+
                            '<input type="text" class="form-control" name="nik" onKeyPress="return isNumberKey(event);" onchange="checkData();" id="wp-nik" placeholder="Nomor Induk Kependudukan (NIK)" required style="padding: 10px;">'+
                        '</div>'+
                        '<img src="{{asset("images/loads.gif")}}" id="loadwp-nik" style="display: none;">'+
                        '<label id="wp-nik-error" class="error" for="wp-nik" style="display: none;"></label>'+
                    '</div>';
        var npwp = '<label class="form-label">Nomor Pokok Wajib Pajak (NPWP) <span class="col-red">*</span></label>'+
                    '<div class="input-group">'+
                        '<div class="form-line">'+
                            '<input type="text" class="form-control" name="npwp" onKeyPress="return isNumberKey(event);" onchange="checkData();" id="wp-npwp" placeholder="Nomor Pokok Wajib Pajak (NPWP)" required style="padding: 10px;">'+
                        '</div>'+
                        '<img src="{{asset("images/loads.gif")}}" id="loadwp-npwp" style="display: none;">'+
                        '<label id="wp-npwp-error" class="error" for="wp-npwp" style="display: none;"></label>'+
                    '</div>';
        if ($('#perorangan').is(':checked')) {
            $('#formWP').html(html+npwp);
            $('#wp-nik').inputmask('9999999999999999', { placeholder: '________________' });
            $('#wp-npwp').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });
            $('#wp-wilayah').selectpicker();
        } else if ($('#badan').is(':checked')) {
            $('#formWP').html(npwp);
            $('#wp-npwp').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });
        }
    }

    function checkData() {
        $('#wp-nama').val('');
        type = 'npwp';
        id = $('#wp-npwp').val();
        $('#loadwp-nik').hide();
        $('#loadwp-npwp').hide();
        jeniswp = $('input[name=jeniswp]:checked').val();
        if ($('#perorangan').is(':checked')) {
            if ($('#wp-wilayah').val() == 'injakarta') {
                type = 'nik';
                id = $('#wp-nik').val();
            }
        }
        $('#loadwp-'+type).show();
        if (jeniswp) {
            $.ajax({
                url: "{{url('checkData')}}",
                data: {_token: '{{ csrf_token() }}', id: id, type: type, jeniswp : jeniswp},
                type: 'POST',
                dataType: 'json',
                success: function(data) {
                    if (data.valid) {
                        $('#wp-nama').val(data.nama);
                        $('#wp-alamat').val(data.alamat);
                        $('#wp-provinsi').val(data.provinsi);
                        $('#wp-kabkot').val(data.kabkot);
                        $('#wp-kecamatan').val(data.kecamatan);
                        $('#wp-kelurahan').val(data.kelurahan);
                        $('#wp-kdpos').val(data.kdpos);
                        $('#wp-rt').val(data.rt);
                        $('#wp-rw').val(data.rw);
                        $('#wp-'+type+'-error').hide();
                    } else {
                        $('#wp-'+type+'-error').html(data.message);
                        $('#wp-'+type+'-error').show();
                    }
                    $('#loadwp-'+type).hide();
                },
                error: function(data) {
                    console.log(data);
                    $('#loadwp-'+type).hide();
                }
            });
        } else {
            alert('silahkan pilih dulu jenis wajib pajak');
            $('#loadwp-'+type).hide();
        }
    }

    function checkPPAT() {
        $('#ppat-nama').val('');
        nik = $('#ppat-nik').val();
        npwp = $('#ppat-npwp').val();
        $('#loadppat').show();
        $.ajax({
            url: "{{url('checkPPAT')}}",
            data: {_token: '{{ csrf_token() }}', nik: nik, npwp: npwp},
            type: 'POST',
            dataType: 'json',
            success: function(data) {
                if (data.valid) {
                    $('#ppat-nama').val(data.nama);
                    $('#ppat-alamat').val(data.alamat);
                    $('#ppat-provinsi').val(data.provinsi);
                    $('#ppat-kabkot').val(data.kabkot);
                    $('#ppat-kecamatan').val(data.kecamatan);
                    $('#ppat-kelurahan').val(data.kelurahan);
                    $('#ppat-kdpos').val(data.kdpos);
                    $('#ppat-rt').val(data.rt);
                    $('#ppat-rw').val(data.rw);
                    $('#ppat-'+data.type+'-error').hide();
                    $('#ppat-nama_bpn_select').html(data.selects);
                    $('#ppat-nama_bpn_select').selectpicker('refresh');
                } else {
                    $('#ppat-nama').val(data.nama);
                    $('#ppat-nama_bpn_select').html(data.selects);
                    $('#ppat-nama_bpn_select').selectpicker('refresh');
                    $('#ppat-'+data.type+'-error').html(data.message);
                    $('#ppat-'+data.type+'-error').show();
                }
                fillData();
                $('#loadppat').hide();
            },
            error: function(data) {
                console.log(data);
                $('#loadppat').hide();
            }
        });
    }

    function fillData() {
        var bpn = $('#ppat-nama_bpn_select').val();
        console.log(bpn);
        if (bpn) {
            console.log($('#'+bpn).data('nama'));
            $('#ppat-nama_bpn').val($('#'+bpn).data('nama'));
            $('#ppat-no_sk').val($('#'+bpn).data('nosk'));
            $('#ppat-alamat_kantor').val($('#'+bpn).data('alamat'));
            $('#ppat-wilayah_tugas').val($('#'+bpn).data('kota'));
        } else {
            $('#ppat-nama_bpn').val('');
            $('#ppat-no_sk').val('');
            $('#ppat-alamat_kantor').val('');
            $('#ppat-wilayah_tugas').val('');
        }
    }

    //allow number only
    function isNumberKey(evt)
    {
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;

        return true;
    }
</script>
@endpush
