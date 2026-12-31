@extends('layouts.registerbsb2')
@section('title', 'DAFTAR')
@section('content')
    <div class="signup-box">
        <div class="logo text-center p-t-35 p-b-30">
            <img src="{{ asset('images/bprd_logo_white.png') }}" height="100">
        </div>
        <div class="col-lg-offset-2 col-md-offset-2 col-lg-8 col-md-8 col-sm-12 col-xs-12">
            <div class="card m-b-40"
                style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 10px;">
                @include('common.status')
                @include('common.errors')
                <div class="body p-t-0 p-b-0 p-l-0 p-r-0">
                    <ul class="nav nav-tabs tab-col-none tab-nav-right text-center" role="tablist">
                        <li role="presentation" class="active" style="width: 50%;">
                            <a href="#home" data-toggle="tab"
                                style="border-radius: 10px 0 0 0; height: 80px; color: #5E5E5F;">
                                Wajib Pajak<br>(Perorangan / Badan / Bendaharawan)
                            </a>
                        </li>
                        <li role="presentation" style="width: 50%;">
                            <a href="#profile" data-toggle="tab"
                                style="border-radius: 0 10px 0 0; height: 80px; color: #5E5E5F;">
                                PPAT<br>(Pejabat Pembuat Akta Tanah)
                            </a>
                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content p-b-40 p-t-20 p-l-20 p-r-20">
                        <div role="tabpanel" class="tab-pane fade in active" id="home">
                            <form id="register_wp" autocomplete="off" method="POST" action="{{ url('/register') }}">
                                @csrf
                                <div class="input-group">
                                    <input name="jeniswp" onchange="showFormWP();" type="radio" id="perorangan"
                                        class="with-gap radio-col-green" value="1" />
                                    <label for="perorangan">Perorangan</label>
                                    <input name="jeniswp" onchange="showFormWP();" type="radio" id="badan"
                                        class="with-gap radio-col-red" value="2" />
                                    <label for="badan">Badan Usaha / Bendaharawan</label>
                                    <label id="wp-jeniswp-error" class="error" for="wp-jeniswp" style="display: none;"></label>
                                </div>

                                <div id="formWP">
                                </div>

                                <label class="form-label">Nomor Telepon</label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input maxlength="20" type="text" class="form-control" name="telp"
                                            value="{{ old('telp') }}" id="wp-telp" placeholder="Nomor Telepon"
                                            style="padding: 10px;">
                                    </div>
                                </div>
                                <label class="form-label">Nomor Handphone <span class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input maxlength="20" type="text" class="form-control" name="nohp"
                                            value="{{ old('nohp') }}" id="wp-nohp" placeholder="Nomor Handphone"
                                            required style="padding: 10px;">
                                    </div>
                                </div>
                                <label class="form-label">Alamat Email <span class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input maxlength="50" type="text" class="form-control" name="alamatemail"
                                            value="{{ old('alamatemail') }}" id="wp-alamatemail" placeholder="Alamat Email" required
                                            style="padding: 10px;">
                                        {{-- <input type="text" class="form-control" name="alamatemail"
                                            value="{{ old('alamatemail') }}" id="wp-alamatemail"
                                            onchange="checkDataPerorangan();" placeholder="Alamat Email" required
                                            style="padding: 10px;"> --}}
                                        <img src="{{ asset('images/loads.gif') }}" id="loadwp-alamatemail"
                                            style="display: none;" autocomplete=false>
                                        <label id="wp-alamatemail-error" class="error" for="wp-alamatemail"
                                            style="display: none;"></label>
                                    </div>
                                </div>
                                <label class="form-label">Password <span class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input maxlength="40" type="password" class="form-control" name="password" minlength="6"
                                            placeholder="Password" required style="padding: 10px;" autocomplete=false>
                                    </div>
                                </div>
                                <label class="form-label">Konfirmasi Password <span class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input maxlength="40" type="password" class="form-control" name="password_confirmation"
                                            minlength="6" placeholder="Konfirmasi Password" required
                                            style="padding: 10px;">
                                    </div>
                                </div>
                                <label class="form-label">Ketentuan <span class="col-red">*</span></label>
                                <div
                                    style="height: 200px; overflow-y: scroll; font-size: 11px; text-align: justify; padding: 10px;">
                                    <p>
                                        BERDASARKAN PERMOHONAN AKUN PAJAK ONINE YANG SAYA AJUKAN DAN DATA/INFORMASI/
                                        KETERANGAN YANG TELAH SAYA ISI SERTA JELASKAN DALAM FORMULIR REGISTRASI APLIKASI
                                        PAJAK ONLINE (UNTUK SELANJUTNYA DISEBUT SEBAGAI DATA), MAKA DENGAN INI SAYA
                                        MENYATAKAN SEBAGAI BERIKUT: <br>
                                    <ol>
                                        <li>BAHWA SAYA MEMBERIKAN DATA DALAM KEADAAN SEHAT JASMANI DAN ROHANI DAN TIDAK
                                            DALAM KONDISI DIPAKSA;</li>
                                        <li>BAHWA SAYA ADALAH ORANG YANG BERHAK DAN BERWENANG DALAM MEMBERIKAN DATA;</li>
                                        <li>BAHWA DATA ADALAH BENAR DAN SAH DAN DAPAT DIPERTANGGUNGJAWABKAN KEBENARAN DAN
                                            KESAHIANNYA;</li>
                                        <li>BAHWA OBJEK PAJAK YANG DIMOHONKAN TIDAK ADA PERMASALAHAN DAN TIDAK DALAM
                                            SENGKETA KEPEMILIKAN DENGAN PIHAK MANAPUN, BAIK SENGKETA TERHADAP SUBYEK
                                            PEMEGANG HAK, MAUPUN OBYEK HAK, TANDA-TANDA BATAS ATAU TANAMAN/BANGUNAN YANG ADA
                                            DIATAS OBJEK PAJAK TERSEBUT;</li>
                                        <li>BAHWA AKAN MENGIKUTI SEMUA KETENTUAN YANG ADA PADA PELAYANAN YANG DIBERIKAN;
                                        </li>
                                        <li>BAHWA DATA TIDAK MELANGGAR PERATURAN PERUNDANG-UNDANGAN YANG BERLAKU;</li>
                                        <li>BAHWA DATA TELAH DIISI DENGAN CARA DAN PROSEDUR YANG BENAR DAN TIDAK TERJADI
                                            KESALAHAN APAPUN TERMASUK TETAPI TIDAK TERBATAS ATAS KESALAHAN PENULISAN, DALAM
                                            BENTUK DAN CARA APAPUN;</li>
                                        <li>BAHWA SAYA MENYADARI BAHWA APAPUN YANG DIKELUARKAN OLEH INSTANSI YANG DIMOHON
                                            BERDASARKAN PERMOHONAN DENGAN DATA INI (TERMASUK TETAPI TIDAK TERBATAS KEPADA
                                            INFORMASI, KETERANGAN, PENJELASAN, SURAT, SURAT KETERANGAN, SURAT KEPUTUSAN,
                                            SURAT PERSETUJUAN), TIDAK MEMBERIKAN HAK, KEWENANGAN, REKOMENDASI, PERSETUJUAN
                                            APAPUN KECUALI APA YANG BENAR-BENAR DISEBUTKAN DALAM SURAT KETERANGAN, SURAT
                                            KEPUTUSAN, SURAT PERSETUJUAN DAN/ATAU DALAM BENTUK APAPUN YANG DIBERIKAN OLEH
                                            INSTANSI DAN DAPAT DIBUKTIKAN DENGAN CARA-CARA YANG DIAKUI OLEH ATURAN
                                            PERUNDANG-UNDANGAN YANG BERLAKU SEBAGAI HASIL/AKIBAT DARI PERMOHONAN BERDASARKAN
                                            DATA;</li>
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
                                            DIBEBANKAN KEPADA SETIAP APARATUR NEGARA DAN/ATAU STAF/PEKERJA DIMANA INSTANSI
                                            KEPADA SIAPA PERMOHONAN INI SAYA TUJUKAN, SEBAGAI AKIBAT TIDAK TERBUKTINYA ANGKA
                                            [1] SAMPAI DENGAN [6] DARI PERNYATAAN SAYA TERSEBUT DI ATAS BERDASARKAN
                                            HUKUM/KEPUTUSAN PERADILAN/PERATURAN PERUNDANG-UNDANGAN YANG TERJADI SEBAGAI
                                            AKIBATNYA;</li>
                                        <li>BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA TIDAK BERTANGGUNG JAWAB ATAS
                                            PIHAK-PIHAK YANG DIRUGIKAN SEBAGAI AKIBAT TIDAK TERBUKTINYA ANGKA [1] SAMPAI
                                            DENGAN [11] DARI PERNYATAAN SAYA TERSEBUT DI ATAS;</li>
                                    </ol>
                                    </p>
                                </div>
                                <div class="form-group">
                                    <input type="checkbox" name="terms" id="terms" class="filled-in chk-col-red">
                                    <label for="terms">Saya setuju dengan syarat dan ketentuan diatas.</label>
                                </div>
                                <div class="m-t-25 m-b-5 align-center">
                                    {!! NoCaptcha::display() !!}
                                </div>
                                <button class="btn btn-block btn-lg bg-blue waves-effect" type="submit"
                                    style="border-radius: 10px;" id="btn_daftar">DAFTAR</button>

                                <div class="m-t-25 m-b--5 align-center">
                                    <a href="{{ url('/login') }}"><em>Sudah Punya Akun?</em></a>
                                </div>

                                <div>
                                    <span class="col-red">*</span>) Wajib Diisi.
                                </div>
                            </form>
                        </div>
                        <div role="tabpanel" class="tab-pane fade" id="profile">
                            <form id="register_ppat" method="POST" action="ppat/register">
                                @csrf
                                <label class="form-label">Nomor Induk Kependudukan (NIK) <span
                                        class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="ppat-nik" onchange="checkDataNIK();" id="ppat-nik" placeholder="Nomor Induk Kependudukan (NIK)" required style="padding: 10px;">
                                    </div>
                                    <label id="ppat-nik-error" class="error" for="ppat-nik"
                                        style="display: none;"></label>
                                </div>
                                <label class="form-label">Nomor Pokok Wajib Pajak (NPWP) <span
                                        class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="npwp" id="ppat-npwp" placeholder="Nomor Pokok Wajib Pajak (NPWP)" required style="padding: 10px;">
                                    </div>
                                    <label id="ppat-npwp-error" class="error" for="ppat-npwp"
                                        style="display: none;"></label>
                                </div>
                                <label class="form-label">Nama Lengkap <span class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="ppat-nama" id="ppat-nama"
                                            placeholder="Nama Lengkap" required style="padding: 10px;" onchange="checkDataNIK()">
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
                                <label class="form-label">Nama Lengkap <small>(sesuai BPN)</small> <span
                                        class="col-red">*</span></label><br>
                                <small>Pastikan Nama, Nomor SK, Alamat Kantor, Wilayah Tugas sesuai dengan Data BPN</small>
                                <div class="input-group">
                                    {{-- <select class="form-control show-tick" id="ppat-nama_bpn_select" name="no_id" onchange="fillData();" required>
                                <option disabled>-- Masukkan NIK / NPWP terlebih dahulu --</option>
                            </select> --}}
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nama_bpn" id="ppat-nama_bpn"
                                            placeholder="Nama Lengkap (sesuai BPN)" required style="padding: 10px;">
                                    </div>
                                    <img src="{{ asset('images/loads.gif') }}" id="loadppat" style="display: none;">
                                    <label id="ppat-bpn-error" class="error" for="ppat-bpn"
                                        style="display: none;"></label>
                                    {{-- <input type="hidden" name="nama_bpn" id="ppat-nama_bpn"> --}}
                                </div>
                                <label class="form-label">Nomor SK BPN <span class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="no_sk" id="ppat-no_sk"
                                            placeholder="Nomor SK BPN" required style="padding: 10px;">
                                    </div>
                                </div>
                                <label class="form-label">Alamat Kantor <span class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="alamat_kantor"
                                            id="ppat-alamat_kantor" placeholder="Alamat Kantor" required
                                            style="padding: 10px;">
                                    </div>
                                </div>
                                <label class="form-label">Wilayah Tugas <span class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="wilayah_tugas"
                                            id="ppat-wilayah_tugas" placeholder="Wilayah Tugas" required
                                            style="padding: 10px;">
                                    </div>
                                </div>
                                <label class="form-label">Nomor Telepon Kantor</label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="telp"
                                            value="{{ old('telp') }}" id="ppat-telp" placeholder="Nomor Telepon"
                                            style="padding: 10px;">
                                    </div>
                                </div>
                                <label class="form-label">Nomor Handphone <span class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nohp"
                                            value="{{ old('nohp') }}" id="ppat-nohp" placeholder="Nomor Handphone"
                                            required style="padding: 10px;">
                                    </div>
                                </div>
                                <label class="form-label">Alamat Email <span class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="alamatemail"
                                            value="{{ old('alamatemail') }}" id="ppat-alamatemail"
                                            placeholder="Alamat Email" required style="padding: 10px;">
                                    </div>
                                </div>
                                <label class="form-label">Password <span class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="password" class="form-control" name="password" id="password-ppat"
                                            minlength="6" placeholder="Password" required style="padding: 10px;">
                                    </div>
                                </div>
                                <label class="form-label">Konfirmasi Password <span class="col-red">*</span></label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="password" class="form-control" name="password_confirmation"
                                            minlength="6" placeholder="Konfirmasi Password" required
                                            style="padding: 10px;">
                                    </div>
                                </div>
                                <label class="form-label">Ketentuan <span class="col-red">*</span></label>
                                <div
                                    style="height: 200px; overflow-y: scroll; font-size: 11px; text-align: justify;padding: 10px;">
                                    <p>
                                        BERDASARKAN PERMOHONAN AKUN PAJAK ONINE YANG SAYA AJUKAN DAN DATA/INFORMASI/
                                        KETERANGAN YANG TELAH SAYA ISI SERTA JELASKAN DALAM FORMULIR REGISTRASI APLIKASI
                                        PAJAK ONLINE (UNTUK SELANJUTNYA DISEBUT SEBAGAI DATA), MAKA DENGAN INI SAYA
                                        MENYATAKAN SEBAGAI BERIKUT: <br>
                                    <ol>
                                        <li>BAHWA SAYA MEMBERIKAN DATA DALAM KEADAAN SEHAT JASMANI DAN ROHANI DAN TIDAK
                                            DALAM KONDISI DIPAKSA;</li>
                                        <li>BAHWA SAYA ADALAH ORANG YANG BERHAK DAN BERWENANG DALAM MEMBERIKAN DATA;</li>
                                        <li>BAHWA DATA ADALAH BENAR DAN SAH DAN DAPAT DIPERTANGGUNGJAWABKAN KEBENARAN DAN
                                            KESAHIANNYA;</li>
                                        <li>BAHWA OBJEK PAJAK YANG DIMOHONKAN TIDAK ADA PERMASALAHAN DAN TIDAK DALAM
                                            SENGKETA KEPEMILIKAN DENGAN PIHAK MANAPUN, BAIK SENGKETA TERHADAP SUBYEK
                                            PEMEGANG HAK, MAUPUN OBYEK HAK, TANDA-TANDA BATAS ATAU TANAMAN/BANGUNAN YANG ADA
                                            DIATAS OBJEK PAJAK TERSEBUT;</li>
                                        <li>BAHWA AKAN MENGIKUTI SEMUA KETENTUAN YANG ADA PADA PELAYANAN YANG DIBERIKAN;
                                        </li>
                                        <li>BAHWA DATA TIDAK MELANGGAR PERATURAN PERUNDANG-UNDANGAN YANG BERLAKU;</li>
                                        <li>BAHWA DATA TELAH DIISI DENGAN CARA DAN PROSEDUR YANG BENAR DAN TIDAK TERJADI
                                            KESALAHAN APAPUN TERMASUK TETAPI TIDAK TERBATAS ATAS KESALAHAN PENULISAN, DALAM
                                            BENTUK DAN CARA APAPUN;</li>
                                        <li>BAHWA SAYA MENYADARI BAHWA APAPUN YANG DIKELUARKAN OLEH INSTANSI YANG DIMOHON
                                            BERDASARKAN PERMOHONAN DENGAN DATA INI (TERMASUK TETAPI TIDAK TERBATAS KEPADA
                                            INFORMASI, KETERANGAN, PENJELASAN, SURAT, SURAT KETERANGAN, SURAT KEPUTUSAN,
                                            SURAT PERSETUJUAN), TIDAK MEMBERIKAN HAK, KEWENANGAN, REKOMENDASI, PERSETUJUAN
                                            APAPUN KECUALI APA YANG BENAR-BENAR DISEBUTKAN DALAM SURAT KETERANGAN, SURAT
                                            KEPUTUSAN, SURAT PERSETUJUAN DAN/ATAU DALAM BENTUK APAPUN YANG DIBERIKAN OLEH
                                            INSTANSI DAN DAPAT DIBUKTIKAN DENGAN CARA-CARA YANG DIAKUI OLEH ATURAN
                                            PERUNDANG-UNDANGAN YANG BERLAKU SEBAGAI HASIL/AKIBAT DARI PERMOHONAN BERDASARKAN
                                            DATA;</li>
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
                                            DIBEBANKAN KEPADA SETIAP APARATUR NEGARA DAN/ATAU STAF/PEKERJA DIMANA INSTANSI
                                            KEPADA SIAPA PERMOHONAN INI SAYA TUJUKAN, SEBAGAI AKIBAT TIDAK TERBUKTINYA ANGKA
                                            [1] SAMPAI DENGAN [6] DARI PERNYATAAN SAYA TERSEBUT DI ATAS BERDASARKAN
                                            HUKUM/KEPUTUSAN PERADILAN/PERATURAN PERUNDANG-UNDANGAN YANG TERJADI SEBAGAI
                                            AKIBATNYA;</li>
                                        <li>BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA TIDAK BERTANGGUNG JAWAB ATAS
                                            PIHAK-PIHAK YANG DIRUGIKAN SEBAGAI AKIBAT TIDAK TERBUKTINYA ANGKA [1] SAMPAI
                                            DENGAN [11] DARI PERNYATAAN SAYA TERSEBUT DI ATAS;</li>
                                    </ol>
                                    </p>
                                </div>
                                <div class="form-group">
                                    <input type="checkbox" name="terms_ppat" id="terms_ppat"
                                        class="filled-in chk-col-red">
                                    <label for="terms_ppat">Saya setuju dengan syarat dan ketentuan diatas.</label>
                                </div>
                                <div class="m-t-25 m-b-5 align-center">
                                    {!! NoCaptcha::display() !!}
                                </div>
                                <button class="btn btn-block btn-lg bg-blue waves-effect" disabled id="register-submit" type="submit"
                                    style="border-radius: 10px;">Daftar</button>

                                <div class="m-t-25 m-b--5 align-center">
                                    <a href="{{ url('/login') }}"><em>Sudah Punya Akun?</em></a>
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
    </div>

    <div class="clearfix"></div>
    <div class="col-xs-12 p-t-20" id="footer-register">
        <div class="container text-center">
            <div class="col-md-3 p-t-15 font-28 hidden-sm hidden-xs">
                <i class="fas fa-phone col-green"></i> 1500-177
            </div>
            <div class="col-md-6 p-t-15 font-14">
                <p class="text-muted small mb-4 mb-lg-0 col-black">
                    &copy; Badan Pendapatan Daerah<br>
                    Gedung Dinas Teknis Jl. Abdul Muis No.66<br>
                    Jakarta Pusat - Daerah Khusus Ibukota Jakarta 10110
                </p>
                <p class="text-muted small mb-4 mb-lg-0 col-black"> Sertifikat elektronik dijamin oleh<br>
                    <img src="{{ asset('images/logo_bsre.png') }}" height="50">
                </p>
            </div>
            <div class="col-md-3 p-t-15 font-28 hidden-sm hidden-xs">
                <a href="https://www.facebook.com/Humaspajakjakarta" target="_blank"
                    class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fa fa-facebook-square"></i></a>
                <a href="https://www.instagram.com/humaspajakjakarta" target="_blank"
                    class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fa fa-instagram"></i></a>
                <a href="https://twitter.com/humaspajakjkt" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i
                        class="fa fa-twitter-square"></i></a>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style type="text/css">
        body {
            position: relative;
            margin: 0;
            padding-bottom: 165px;
            min-height: 100vh;
        }

        #footer-register {
            background: white;
            padding: 15px;
            font-size: 18px;
            line-height: 1;
            position: absolute;
            bottom: 0;
        }
    </style>
@endpush
{!! NoCaptcha::renderJs() !!}

@push('script')
    <!-- Input Mask Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.2.0/crypto-js.min.js" integrity="sha512-a+SUDuwNzXDvz4XrIcXHuCf089/iJAoN4lmrXJg18XnduKK6YlDHNRalv4yd1N40OKI80tFidF+rqTFKGPoWFQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script type="text/javascript">
        var status_validate = true;
        var form_ready_submitted = false;

        var onloadCallback = function() {
            alert("grecaptcha is ready!");
        };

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
            highlight: function(input) {
                console.log(input);
                $(input).parents('.form-line').addClass('error');
            },
            unhighlight: function(input) {
                $(input).parents('.form-line').removeClass('error');
            },
            errorPlacement: function(error, element) {
                $(element).parents('.input-group').append(error);
                $(element).parents('.form-group').append(error);
            },
            submitHandler: function(form, event) {
                form.submit();


                // if ($('#badan').is(':checked')) {
                //     event.preventDefault();
                //     console.log('need to check npwp');
                //     $.ajax({
                //         url: "{{ url('checkDataEncrypt') }}",
                //         data: {
                //             _token: '{{ csrf_token() }}',
                //             id: $('#wp-npwp').val(),
                //             type: 'npwp',
                //             jeniswp: $('input[name=jeniswp]:checked').val()
                //         },
                //         type: 'POST',
                //         // processData: false,
                //         // contentType: false, // Corrected content type
                //         success: function(data) {
                //             // var data = atob(data);
                //             // data = JSON.parse(data);
                //             var key = "1Up6uJo/rUY0o3VHjac73ExFWjxp1RP8CZl2tBPv1Ug=";
                //             let encryptStr = CryptoJS.enc.Base64.parse(data.encrypted_data);
                //             let encryptData = encryptStr.toString(CryptoJS.enc.Utf8);
                //             encryptData = JSON.parse(encryptData);
                //             let iv = CryptoJS.enc.Base64.parse(encryptData.iv);
                //             var decrypted = CryptoJS.AES.decrypt(encryptData.value,  CryptoJS.enc.Base64.parse(key), {
                //                 iv : iv,
                //                 mode: CryptoJS.mode.CBC,
                //                 padding: CryptoJS.pad.Pkcs7
                //             });

                //             decrypted = CryptoJS.enc.Utf8.stringify(decrypted);
                //             decrypted = JSON.parse(decrypted)
                //             if ($('#wp-nama').val()) {
                //                 if ((decrypted.value == false) || ($('#wp-nama').val().toLowerCase() != decrypted.nama.toLowerCase())) {
                //                     $('#wp-npwp-error').html(
                //                         "Nama yang anda inputkan tidak sesuai dengan data NPWP"
                //                     );
                //                     $('#wp-nama').focus();
                //                     $('#wp-npwp-error').show();
                //                     $('#loadwp-npwp').hide();
                //                 }else{
                //                     $('#wp-nama').val(decrypted.nama);
                //                     $('#wp-alamat').val(decrypted.alamat);
                //                     $('#wp-provinsi').val(decrypted.provinsi);
                //                     $('#wp-kabkot').val(decrypted.kabkot);
                //                     $('#wp-kecamatan').val(decrypted.kecamatan);
                //                     $('#wp-kelurahan').val(decrypted.kelurahan);
                //                     $('#wp-kdpos').val(decrypted.kdpos);
                //                     $('#wp-rt').val(decrypted.rt);
                //                     $('#wp-rw').val(decrypted.rw);
                //                     $('#wp-npwp-error').hide();

                //                     form.submit();
                //                 }
                //             }else{
                //                 $('#wp-npwp-error').html(
                //                     decrypted.value ? data.message : "Silahkan isi kolom nama"
                //                 );
                //                 $('#wp-nama').focus();
                //                 $('#wp-npwp-error').show();
                //                 $('#loadwp-npwp').hide();
                //             }
                //             // if (data.valid) {
                //             //     $('#wp-nama').val(data.nama);
                //             //     $('#wp-alamat').val(data.alamat);
                //             //     $('#wp-provinsi').val(data.provinsi);
                //             //     $('#wp-kabkot').val(data.kabkot);
                //             //     $('#wp-kecamatan').val(data.kecamatan);
                //             //     $('#wp-kelurahan').val(data.kelurahan);
                //             //     $('#wp-kdpos').val(data.kdpos);
                //             //     $('#wp-rt').val(data.rt);
                //             //     $('#wp-rw').val(data.rw);
                //             //     $('#wp-npwp-error').hide();
                //             // } else {
                //             //     $('#wp-npwp-error').html(data.message);
                //             //     $('#wp-npwp-error').show();
                //             // }
                //             // $('#loadwp-npwp').hide();
                //         },
                //         error: function(data) {
                //             $('#wp-npwp-error').html(
                //                 "Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi!"
                //                 );
                //             $('#wp-npwp-error').show();
                //             $('#loadwp-npwp').hide();
                //         }
                //     });
                // }
                // else {
                //     form.submit();
                // }
            }
        });

        var $validate_ppat = $('#register_ppat').validate({
            rules: {
                'terms_ppat': {
                    required: true
                },
                'password_confirmation': {
                    equalTo: '[id="password-ppat"]'
                },
                'alamatemail': 'email'
            },
            highlight: function(input) {
                console.log(input);
                $(input).parents('.form-line').addClass('error');
            },
            unhighlight: function(input) {
                $(input).parents('.form-line').removeClass('error');
            },
            errorPlacement: function(error, element) {
                $(element).parents('.input-group').append(error);
                $(element).parents('.form-group').append(error);
            },
            submitHandler: function (form, event) {
                event.preventDefault();
                if (status_validate == false) {

                }else if(status_validate) {
                    form.submit();
                }
            }
        });

        $(function() {
            console.log('ready function');
            showFormWP();
            $('#ppat-nik').inputmask('9999999999999999', {
                placeholder: '________________'
            });
            $('#ppat-npwp').inputmask('99.999.999.9-999.999', {
                placeholder: '__.___.___._-___.___'
            });
            window.yourCaptchaCallback = function () {

                console.log('captcha is being clicked');
                enableSubmitButton();
            };

            var captchaWidget = document.getElementById('g-recaptcha');
            captchaWidget && captchaWidget.addEventListener('click', function() {
                console.log('captcha is complete');

                yourCaptchaCallback();
            });
        });

        function showFormWP() {
            $('#wp-nama').val('');
            $('#wp-alamatemail').val('');
            $('#wp-alamatemail').removeAttr('');
            $('#wp-password').val('');
            $('#wp-password').removeAttr('');

            var html =
                // '<label class="form-label">Wilayah <span class="col-red">*</span></label>'+
                // '<div class="input-group">'+
                //     '<select class="form-control show-tick" id="wp-wilayah" name="wilayah" onchange="checkData();">'+
                //         '<option disabled>-- Pilih Wilayah --</option>'+
                //         '<option value="injakarta">Dalam Jakarta</option>'+
                //         '<option value="outjakarta">Luar Jakarta</option>'+
                //     '</select>'+
                // '</div>'+



                '<label class="form-label">Nama Wajib Pajak <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="text" class="form-control wp-register" name="nama" id="wp-nama" placeholder="Nama Wajib Pajak" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadwp-nama" style="display: none;">' +
                '<label id="wp-nama-error" class="error" for="wp-nama" style="display: none;"></label>' +
                '</div>' +
                '<label class="form-label">Alamat Wajib Pajak <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input maxlength="250" type="text" class="form-control wp-register" name="alamat" id="wp-alamat" placeholder="Alamat Wajib Pajak" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadwp-alamat" style="display: none;">' +
                '<label id="wp-alamat-error" class="error" for="wp-alamat" style="display: none;"></label>' +
                '</div>' +
                '<label class="form-label">RT <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input maxlength="3" type="number" class="form-control wp-register" name="rt" id="wp-rt" placeholder="Alamat Wajib Pajak" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadwp-rt" style="display: none;">' +
                '<label id="wp-rt-error" class="error" for="wp-rt" style="display: none;"></label>' +
                '</div>' +
                '<label class="form-label">RW <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input maxlength="3" type="number" class="form-control wp-register" name="rw" id="wp-rw" placeholder="Alamat Wajib Pajak" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadwp-rw" style="display: none;">' +
                '<label id="wp-rw-error" class="error" for="wp-rw" style="display: none;"></label>' +
                '</div>' +
                '<label class="form-label">Kelurahan <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="text" class="form-control wp-register" name="kelurahan" id="wp-kelurahan" placeholder="Kelurahan Wajib Pajak" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadwp-kelurahan" style="display: none;">' +
                '<label id="wp-kelurahan-error" class="error" for="wp-kelurahan" style="display: none;"></label>' +
                '</div>' +
                '<label class="form-label">Kecamatan <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="text" class="form-control wp-register" name="kecamatan" id="wp-kecamatan" placeholder="Kecamatan Wajib Pajak" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadwp-kecamatan" style="display: none;">' +
                '<label id="wp-kecamatan-error" class="error" for="wp-kecamatan" style="display: none;"></label>' +
                '</div>' +
                '<label class="form-label">Kabupaten/Kota <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="text" class="form-control wp-register" name="kabupaten" id="wp-kabupaten" placeholder="Kabupaten/Kota Wajib Pajak" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadwp-kabupaten" style="display: none;">' +
                '<label id="wp-kabupaten-error" class="error" for="wp-kabupaten" style="display: none;"></label>' +
                '</div>' +
                '<label class="form-label">Provinsi <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                    '<select class="form-control show-tick" id="wp-wilayah" name="wilayah" onchange="selectProvinsi(this.value)">'+
                        '<option value="injakarta">DKI Jakarta</option>'+
                        '<option value="outjakarta">Luar DKI Jakarta</option>'+
                    '</select>'+
                '<div class="form-line" id="provinsi-name-show" style="display:none;">' +
                '<input type="text" class="form-control wp-register" name="provinsi" id="wp-provinsi" placeholder="Provinsi Wajib Pajak" required style="padding: 10px;" value="DKI JAKARTA">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadwp-provinsi" style="display: none;">' +
                '<label id="wp-provinsi-error" class="error" for="wp-provinsi" style="display: none;"></label>' +
                '</div>' +
                '<label class="form-label">Nomor Induk Kependudukan (NIK) <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                // '<input type="text" class="form-control wp-register" name="nik" onKeyPress="return isNumberKey(event);"  id="wp-nik" placeholder="Nomor Induk Kependudukan (NIK)" required style="padding: 10px;">' +
                '<input type="text" class="form-control wp-register" name="nik" onKeyPress="return isNumberKey(event);" onchange="checkDataPerorangan();" id="wp-nik" placeholder="Nomor Induk Kependudukan (NIK)" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadwp-nik" style="display: none;">' +
                '<label id="wp-nik-error" class="error" for="wp-nik" style="display: none;"></label>' +
                '</div>' +
                // '<label class="form-label">Wilayah <span class="col-red">*</span></label>'+
                // '<div class="input-group">'+
                //     '<select class="form-control show-tick" id="wp-wilayah" name="wilayah">'+
                //         '<option value="injakarta">Dalam Jakarta</option>'+
                //         '<option value="outjakarta">Luar Jakarta</option>'+
                //     '</select>'+
                // '</div>'+
                // '<div class="input-group">' +
                // '<div class="form-line">' +
                // '<input type="text" class="form-control wp-register" name="wilayah" id="wp-wilayah-perorangan" placeholder="Wilayah" required readonly style="padding: 10px;">' +
                // '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadwp-wilayah" style="display: none;">' +
                '<label id="wp-wilayah-error" class="error" for="wp-nik" style="display: none;"></label>' +
                '</div>' +
                '<label class="form-label">Nomor Pokok Wajib Pajak (NPWP)</label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="text" class="form-control" name="npwp" onKeyPress="return isNumberKey(event);" id="wp-npwp" placeholder="Nomor Pokok Wajib Pajak (NPWP)" style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadwp-npwp" style="display: none;">' +
                '<label id="wp-npwp-error" class="error" for="wp-npwp" style="display: none;"></label>' +
                '</div>' +
                '<input type="hidden" class="form-control" name="kabkot" id="wp-kabkot">' +
                '<input type="hidden" class="form-control" name="kdpos" id="wp-kdpos">'

            ;
            var npwp = '<label class="form-label">Nomor Pokok Wajib Pajak (NPWP) <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="text" class="form-control" name="npwp" onKeyPress="return isNumberKey(event);" onchange="checkData();" id="wp-npwp" placeholder="Nomor Pokok Wajib Pajak (NPWP)" required style="padding: 10px;">' +
                '</div>' +
                '<img src="{{ asset('images/loads.gif') }}" id="loadwp-npwp" style="display: none;">' +
                '<label id="wp-npwp-error" class="error" for="wp-npwp" style="display: none;"></label>' +
                '</div>' +

                '<label class="form-label">Nama Lengkap <span class="col-red">*</span></label>' +
                '<div class="input-group">' +
                '<div class="form-line">' +
                '<input type="text" class="form-control" name="nama" id="wp-nama" placeholder="Nama Lengkap" required style="padding: 10px;">' +
                '<input type="hidden" name="alamat" id="wp-alamat">' +
                '<input type="hidden" name="provinsi" id="wp-provinsi">' +
                '<input type="hidden" name="kabkot" id="wp-kabkot">' +
                '<input type="hidden" name="kecamatan" id="wp-kecamatan">' +
                '<input type="hidden" name="kelurahan" id="wp-kelurahan">' +
                '<input type="hidden" name="kdpos" id="wp-kdpos">' +
                '<input type="hidden" name="rt" id="wp-rt">' +
                '<input type="hidden" name="rw" id="wp-rw">' +
                '</div>' +
                '</div>'

            ;

            if ($('#perorangan').is(':checked')) {
                $('#formWP').html(html);
                $('#wp-nik').inputmask('9999999999999999', {
                    placeholder: '________________'
                });
                $('#wp-npwp').inputmask('99.999.999.9-999.999', {
                    placeholder: '__.___.___._-___.___'
                });
                $('#wp-wilayah').selectpicker();
            } else if ($('#badan').is(':checked')) {
                $('#formWP').html(npwp);
                $('#wp-npwp').inputmask('99.999.999.9-999.999', {
                    placeholder: '__.___.___._-___.___'
                });
            }
        }

        function checkDataPerorangan() {
            // $('#wp-nama').val('');
            // type = 'npwp';
            // id = $('#wp-npwp').val();
            // $('#loadwp-nik').hide();
            // $('#loadwp-npwp').hide();
            // jeniswp = $('input[name=jeniswp]:checked').val();
            // if ($('#perorangan').is(':checked')) {
            //     if ($('#wp-wilayah').val() == 'injakarta') {
            //         type = 'nik';
            //         id = $('#wp-nik').val();
            //     }
            // }
            // if(document.getElementById("wp-nama").value.length == 0)
            // {
            //     //alert("empty")
            //     $('#wp-'+type+'-error').html("Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi!");
            // }




            jeniswp = $('input[name=jeniswp]:checked').val();
            var status_validate = true;
            if ($('#perorangan').is(':checked')) {
                type = 'nik';
                id = $('#wp-nik').val();
                nama = $('#wp-nama').val();
                alamat = $('#wp-alamat').val();
                rt = $('#wp-rt').val();
                rw = $('#wp-rw').val();
                kelurahan = $('#wp-kelurahan').val();
                kecamatan = $('#wp-kecamatan').val();
                kabupaten = $('#wp-kabupaten').val();
                provinsi = $('#wp-provinsi').val();
                alamatemail = $('#wp-alamatemail').val();
            }

            $('#loadwp-' + type).show();
            if (jeniswp) {
                if (alamatemail) {
                    if ($('#wp-alamatemail').val() == '') {
                        $('#wp-alamatemail').val('');
                        $('#wp-alamatemail-error').html("Silakan isi alamat terlebih dahulu!");
                        $('#wp-alamatemail-error').show();
                    }
                    $.ajax({
                        url: "{{ url('checkEmail') }}",
                        data: {
                            _token: '{{ csrf_token() }}',
                            alamatemail: alamatemail
                        },
                        type: 'POST',
                        dataType: 'json',
                        success: function(data) {
                            if (data.email_is_registered == true) {
                                $('#wp-alamatemail-error').html(
                                    "Email sudah terdaftar. Masukkan alamat email lainnya!");
                                $('#wp-alamatemail-error').show();
                                $('#wp-alamatemail').val('');
                            }

                            $('#wp-' + type + '-error').html(data.message);
                            $('#wp-' + type + '-error').show();
                            $('#loadwp-' + type).hide();
                        },
                    });
                } else {
                    if ($('#wp-nama').val() == '') {
                        $('#wp-nik').val('');
                        $('#wp-nama-error').html("Silakan isi nama wajib pajak terlebih dahulu!");
                        $('#wp-nama-error').show();
                    }

                    if ($('#wp-alamat').val() == '') {
                        $('#wp-nik').val('');
                        $('#wp-alamat-error').html("Silakan isi alamat wajib pajak terlebih dahulu!");
                        $('#wp-alamat-error').show();
                    }
                    if ($('#wp-rt').val() == '') {
                        $('#wp-nik').val('');
                        $('#wp-rt-error').html("Silakan isi rt wajib pajak terlebih dahulu!");
                        $('#wp-rt-error').show();
                    }
                    if ($('#wp-rw').val() == '') {
                        $('#wp-nik').val('');
                        $('#wp-rw-error').html("Silakan isi rw wajib pajak terlebih dahulu!");
                        $('#wp-rw-error').show();
                    }
                    if ($('#wp-kelurahan').val() == '') {
                        $('#wp-nik').val('');
                        $('#wp-kelurahan-error').html("Silakan isi kelurahan wajib pajak terlebih dahulu!");
                        $('#wp-kelurahan-error').show();
                    }
                    if ($('#wp-kecamatan').val() == '') {
                        $('#wp-nik').val('');
                        $('#wp-kecamatan-error').html("Silakan isi kecamatan wajib pajak terlebih dahulu!");
                        $('#wp-kecamatan-error').show();
                    }
                    if ($('#wp-provinsi').val() == '') {
                        $('#wp-nik').val('');
                        $('#wp-provinsi-error').html("Silakan isi provinsi wajib pajak terlebih dahulu!");
                        $('#wp-provinsi-error').show();
                    }
                    if ($('#wp-nik').val() == '') {
                        $('#wp-nik').val('');
                        $('#wp-nik-error').html("Silakan isi NIK terlebih dahulu!");
                        $('#wp-nik-error').show();
                    }
                    $.ajax({
                        url: "{{ url('checkDataPerorangan') }}",
                        data: {
                            _token: '{{ csrf_token() }}',
                            id: id,
                            type: type,
                            jeniswp: jeniswp,
                            nama: nama,
                            alamat: alamat,
                            rt: rt,
                            rw: rw,
                            kelurahan: kelurahan,
                            kecamatan: kecamatan,
                            kabupaten: kabupaten,
                            provinsi: provinsi
                        },
                        type: 'POST',
                        dataType: 'json',
                        success: function(data) {
                            if (data.NAMA_LGKP == 'Tidak Sesuai') {
                                $('#wp-nama-error').html("Tidak Sesuai");
                                $('#wp-nama-error').show();
                                $('#wp-nik').val('');
                                $("input:text:visible:first").focus();
                                status_validate = false;
                                $('#wp-nama').attr('readonly', false);
                            } else {
                                $('#wp-nama-error').html("");
                                $('#wp-nama-error').hide();
                                $('#wp-nama').attr('readonly', true);
                            }
                            if (data.NIK == 'Tidak Sesuai') {
                                $('#wp-nik-error').html("Tidak Sesuai");
                                $('#wp-nik-error').show();
                                $('#wp-nik').val('');
                                $("input:text:visible:first").focus();
                                //status_validate = false;
                                //$('#wp-nik').attr('readonly', false);
                            }
                            //dihilangkan per 21 Juni 2022
                            // if(data.ALAMAT == 'Tidak Sesuai'){
                            //     $('#wp-alamat-error').html("Tidak Sesuai");
                            //     $('#wp-alamat-error').show();
                            //     $('#wp-nik').val('');
                            //     $("input:text:visible:first").focus();
                            //     status_validate = false;
                            //     $('#wp-alamat').attr('readonly', false);
                            // }else{
                            //     $('#wp-alamat-error').html("");
                            //     $('#wp-alamat-error').hide();
                            //     $('#wp-alamat').attr('readonly', true);
                            // }
                            // if(data.NO_RT == 'Tidak Sesuai'){
                            //     $('#wp-rt-error').html("Tidak Sesuai");
                            //     $('#wp-rt-error').show();
                            //     $('#wp-nik').val('');
                            //     $("input:text:visible:first").focus();
                            //     status_validate = false;
                            //     $('#wp-rt').attr('readonly', false);
                            // }else{
                            //     $('#wp-rt-error').html("");
                            //     $('#wp-rt-error').hide();
                            //     $('#wp-rt').attr('readonly', true);
                            // }
                            // if(data.NO_RW == 'Tidak Sesuai'){
                            //     $('#wp-rw-error').html("Tidak Sesuai");
                            //     $('#wp-rw-error').show();
                            //     $('#wp-nik').val('');
                            //     $("input:text:visible:first").focus();
                            //     status_validate = false;
                            //     $('#wp-rw').attr('readonly', false);
                            // }else{
                            //     $('#wp-rw-error').html("");
                            //     $('#wp-rw-error').hide();
                            //     $('#wp-rw').attr('readonly', true);
                            // }
                            // if(data.KEL_NAME == 'Tidak Sesuai'){
                            //     $('#wp-kelurahan-error').html("Tidak Sesuai");
                            //     $('#wp-kelurahan-error').show();
                            //     $('#wp-nik').val('');
                            //     $("input:text:visible:first").focus();
                            //     status_validate = false;
                            //     $('#wp-kelurahan').attr('readonly', false);
                            // }else{
                            //     $('#wp-kelurahan-error').html("");
                            //     $('#wp-kelurahan-error').hide();
                            //     $('#wp-kelurahan').attr('readonly', true);
                            // }
                            // if(data.KEC_NAME == 'Tidak Sesuai'){
                            //     $('#wp-kecamatan-error').html("Tidak Sesuai");
                            //     $('#wp-kecamatan-error').show();
                            //     $('#wp-nik').val('');
                            //     $("input:text:visible:first").focus();
                            //     status_validate = false;
                            //     $('#wp-kecamatan').attr('readonly', false);
                            // }else{
                            //     $('#wp-kecamatan-error').html("");
                            //     $('#wp-kecamatan-error').hide();
                            //     $('#wp-kecamatan').attr('readonly', true);
                            // }
                            // if(data.KAB_NAME == 'Tidak Sesuai'){
                            //     $('#wp-kabupaten-error').html("Tidak Sesuai");
                            //     $('#wp-kabupaten-error').show();
                            //     $('#wp-nik').val('');
                            //     $("input:text:visible:first").focus();
                            //     status_validate = false;
                            //     $('#wp-kabupaten').attr('readonly', false);
                            // }else{
                            //     $('#wp-kabupaten-error').html("");
                            //     $('#wp-kabupaten-error').hide();
                            //     $('#wp-kabupaten').attr('readonly', true);
                            // }
                            // if(data.PROP_NAME == 'Tidak Sesuai'){
                            //     $('#wp-provinsi-error').html("Tidak Sesuai");
                            //     $('#wp-provinsi-error').show();
                            //     $('#wp-nik').val('');
                            //     $("input:text:visible:first").focus();
                            //     status_validate = false;
                            //     $('#wp-provinsi').attr('readonly', false);
                            // }else{
                            //     $('#wp-provinsi-error').html("");
                            //     $('#wp-provinsi-error').hide();
                            //     $('#wp-provinsi').attr('readonly', true);
                            // }

                            if (data.NO_PROP == 31) {
                                $('#wp-wilayah-perorangan').val('DKI JAKARTA');
                            } else {
                                $('#wp-wilayah-perorangan').val('LUAR DKI JAKARTA');
                            }

                            // if(status_validate){
                            //     $('.wp-register').attr('readonly', true);
                            // }

                            $('#wp-kdpos').val('');
                            $('#wp-kabkot').val(kabupaten);

                            /*
                            valid' => true,
                            'NIK' => $response->NIK,
                            'NAMA_LGKP' => $response->NAMA_LGKP,
                            'NO_PROP' => $response->NO_PROP,
                            'NO_KAB' => $response->NO_KAB,
                            'ALAMAT' => $response->ALAMAT,
                            'NO_RT' => $response->NO_RT,
                            'NO_RW' => $response->NO_RW,
                            'KEL_NAME' => $response->KEL_NAME,
                            'KEC_NAME' => $response->KEC_NAME,
                            */
                            // $('#wp-nama').val(data.nama);
                            // $('#wp-alamat').val(data.alamat);
                            // $('#wp-provinsi').val(data.provinsi);
                            // $('#wp-kabkot').val(data.kabkot);
                            // $('#wp-kecamatan').val(data.kecamatan);
                            // $('#wp-kelurahan').val(data.kelurahan);
                            // $('#wp-kdpos').val(data.kdpos);
                            // $('#wp-rt').val(data.rt);
                            // $('#wp-rw').val(data.rw);
                            //$('#wp-'+type+'-error').hide();
                            //} else {
                            //alert("else");
                            $('#wp-' + type + '-error').html(data.message);
                            $('#wp-' + type + '-error').show();
                            // }
                            $('#loadwp-' + type).hide();
                        },
                        error: function(data) {
                            $('#wp-' + type + '-error').html(
                                "Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi!"
                                );
                            $('#wp-' + type + '-error').show();
                            $('#loadwp-' + type).hide();
                        }
                    });
                }
            } else {
                alert('silahkan pilih dulu jenis wajib pajak');
                $('#loadwp-' + type).hide();
            }
        }
        $(document).ready(function(){
            $("#btn_daftar").attr('disabled',true);
            $('#wp-jeniswp-error').html("");
            $('#wp-jeniswp-error').hide();
        });
        $('input[name=jeniswp]').change(function() {
            $("#btn_daftar").attr('disabled',false);
        });

        function checkEmail() {
            jeniswp = $('input[name=jeniswp]:checked').val();
            if ($('#perorangan').is(':checked')) {
                type = 'nik';
                alamatemail = $('#wp-alamatemail').val();
            }

            $('#loadwp-' + type).show();
            if (jeniswp) {
                $.ajax({
                    url: "{{ url('checkEmail') }}",
                    data: {
                        _token: '{{ csrf_token() }}',
                        alamatemail: alamatemail
                    },
                    type: 'POST',
                    dataType: 'json',
                    success: function(data) {
                        if (data.email_is_registered == true) {
                            $('#wp-alamatemail-error').html("Email sudah digunakan");
                            $('#wp-alamatemail-error').show();
                            $('#wp-alamatemail').val('');
                        }

                        $('#wp-' + type + '-error').html(data.message);
                        $('#wp-' + type + '-error').show();
                        $('#loadwp-' + type).hide();
                    },
                    error: function(data) {
                        console.log(data);
                        $('#wp-' + type + '-error').html(
                            "Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi!"
                            );
                        $('#wp-' + type + '-error').show();
                        $('#loadwp-' + type).hide();
                    }
                });
            } else {
                alert('silahkan pilih dulu jenis wajib pajak');
                $('#loadwp-' + type).hide();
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
                //if ($('#wp-wilayah').val() == 'injakarta') {
                type = 'nik';
                id = $('#wp-nik').val();
                //}
            }
            $('#loadwp-' + type).show();
            if (jeniswp) {
                $.ajax({
                    url: "{{ url('checkData') }}",
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        type: type,
                        jeniswp: jeniswp
                    },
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
                            $('#wp-' + type + '-error').hide();
                        } else {
                            $('#wp-' + type + '-error').html(data.message);
                            $('#wp-' + type + '-error').show();
                        }
                        $('#loadwp-' + type).hide();
                    },
                    error: function(data) {
                        console.log(data);
                        $('#wp-' + type + '-error').html(
                            "Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi!"
                            );
                        $('#wp-' + type + '-error').show();
                        $('#loadwp-' + type).hide();
                    }
                });
            } else {
                alert('silahkan pilih dulu jenis wajib pajak');
                $('#loadwp-' + type).hide();
            }
        }

        function checkPPAT() {
            $('#ppat-nama').val('');
            nik = $('#ppat-nik').val();
            npwp = $('#ppat-npwp').val();
            $('#loadppat').show();
            $.ajax({
                url: "{{ url('checkPPAT') }}",
                data: {
                    _token: '{{ csrf_token() }}',
                    nik: nik,
                    npwp: npwp
                },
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
                        $('#ppat-' + data.type + '-error').hide();
                        $('#ppat-nama_bpn_select').html(data.selects);
                        $('#ppat-nama_bpn_select').selectpicker('refresh');
                    } else {
                        $('#ppat-nama').val(data.nama);
                        $('#ppat-nama_bpn_select').html(data.selects);
                        $('#ppat-nama_bpn_select').selectpicker('refresh');
                        $('#ppat-' + data.type + '-error').html(data.message);
                        $('#ppat-' + data.type + '-error').show();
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
                console.log($('#' + bpn).data('nama'));
                $('#ppat-nama_bpn').val($('#' + bpn).data('nama'));
                $('#ppat-no_sk').val($('#' + bpn).data('nosk'));
                $('#ppat-alamat_kantor').val($('#' + bpn).data('alamat'));
                $('#ppat-wilayah_tugas').val($('#' + bpn).data('kota'));
            } else {
                $('#ppat-nama_bpn').val('');
                $('#ppat-no_sk').val('');
                $('#ppat-alamat_kantor').val('');
                $('#ppat-wilayah_tugas').val('');
            }
        }

        function checkDataNIK() {
            // $('#wp-nama').val('');
            // type = 'npwp';
            // id = $('#wp-npwp').val();
            // $('#loadwp-nik').hide();
            // $('#loadwp-npwp').hide();
            // jeniswp = $('input[name=jeniswp]:checked').val();
            // if ($('#perorangan').is(':checked')) {
            //     if ($('#wp-wilayah').val() == 'injakarta') {
            //         type = 'nik';
            //         id = $('#wp-nik').val();
            //     }
            // }
            // if(document.getElementById("wp-nama").value.length == 0)
            // {
            //     //alert("empty")
            //     $('#wp-'+type+'-error').html("Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi!");
            // }

            if ($('#ppat-nama').val() == '') {
                $('#ppat-nama-error').html("Silakan isi nama wajib pajak terlebih dahulu!");
                $('#ppat-nama-error').show();
            }
            if ($('#ppat-nik').val() == '') {
                $('#ppat-nik').val('');
                $('#ppat-nik-error').html("Silakan isi NIK terlebih dahulu!");
                $('#ppat-nik-error').show();
            }
            $.ajax({
                url: "{{ url('checkNIKV2') }}",
                data: {
                    _token: '{{ csrf_token() }}',
                    id: $('#ppat-nik').val(),
                    type: 'nik',
                    nama: $('#ppat-nama').val(),
                },
                type: 'POST',
                dataType: 'json',
                success: function(data) {
                    if (data.NAMA_LGKP == 'Tidak Sesuai') {
                        $validate_ppat.showErrors({
                            'ppat-nama': 'Tidak Sesuai'
                        });
                        // $('#ppat-nama-error').html("Tidak Sesuai");
                        // $('#ppat-nama-error').show();
                        // $('#ppat-nama').val('');
                        $("input:text:visible:first").focus();
                        status_validate = false;
                        // $('#ppat-nama').attr('readonly', false);
                    } else {
                        $('#ppat-nama-error').html("");
                        $('#ppat-nama-error').hide();
                        status_validate = true;
                        // $('#ppat-nama').attr('readonly', true);
                    }
                    if (data.NIK == 'Tidak Sesuai') {
                        // $('#ppat-nik-error').html("Tidak Sesuai");
                        // $('#ppat-nik-error').show();
                        $validate_ppat.showErrors({
                            'ppat-nik': 'Tidak Sesuai'
                        });
                        // $('#ppat-nik').val('');
                        $("input:text:visible:first").focus();
                        // status_validate = false;
                        //$('#wp-nik').attr('readonly', false);
                    }

                    $validate_ppat.valid();

                    // if(status_validate){
                    //     $('.wp-register').attr('readonly', true);
                    // }

                    if (data.valid == true && data.NAMA_LGKP != 'Tidak Sesuai' && data.NIK == 'Sesuai') {
                        $('#register-submit').prop('disabled', false);
                    }
                    /*
                    valid' => true,
                    'NIK' => $response->NIK,
                    'NAMA_LGKP' => $response->NAMA_LGKP,
                    'NO_PROP' => $response->NO_PROP,
                    'NO_KAB' => $response->NO_KAB,
                    'ALAMAT' => $response->ALAMAT,
                    'NO_RT' => $response->NO_RT,
                    'NO_RW' => $response->NO_RW,
                    'KEL_NAME' => $response->KEL_NAME,
                    'KEC_NAME' => $response->KEC_NAME,
                    */
                    // $('#wp-nama').val(data.nama);
                    // $('#wp-alamat').val(data.alamat);
                    // $('#wp-provinsi').val(data.provinsi);
                    // $('#wp-kabkot').val(data.kabkot);
                    // $('#wp-kecamatan').val(data.kecamatan);
                    // $('#wp-kelurahan').val(data.kelurahan);
                    // $('#wp-kdpos').val(data.kdpos);
                    // $('#wp-rt').val(data.rt);
                    // $('#wp-rw').val(data.rw);
                    //$('#wp-'+type+'-error').hide();
                    //} else {
                    //alert("else");
                    $('#ppat-nik-error').html(data.message);
                    $('#ppat-nik-error').show();
                    // }
                    // $('#loadwp-' + type).hide();
                },
                error: function(data) {
                    $('#ppat-nik-error').html("Layanan pengecekan sedang mengalami gangguan, silakan coba beberapa saat lagi!");
                    $('#ppat-nik-error').show();
                }
            });
        }


        //allow number only
        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;

            return true;
        }

        function selectProvinsi(prov) {
            if (prov == 'outjakarta') {
                $('#provinsi-name-show').show();
                $('#wp-provinsi').val('');
                // $('#wp-provinsi').val('outjakarta');
                // $('#wp-wilayah_code').val('outjakarta');
            }else{
                $('#wp-provinsi').val('DKI JAKARTA');
                $('#provinsi-name-show').hide();
                // $('#wp-provinsi').val('injakarta');
                // $('#wp-wilayah_code').val('injakarta');
            }
        }
    </script>
@endpush
