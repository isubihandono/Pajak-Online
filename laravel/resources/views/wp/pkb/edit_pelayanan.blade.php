@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">Formulir Lapor Jual Kendaraan Bermotor</h1>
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
                <form action="{{url('wp/pkb/update_pelayanan')}}" method="post" enctype="multipart/form-data" id="form-pelayanan">
                    <input type="hidden" class="form-control" readonly id="id" name="id" value="{{$dataDetail->id}}">
                    @csrf
                    <h4>I. Identitas Wajib Pajak :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                        <tr>
                            <th width="150">Nama Wajib Pajak</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nama" id="nama" value="{{ $dataDetail->nama_pelapor }}" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Alamat Wajib Pajak<span class="col-red">*</span></th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="alamat" id="alamat" value="{{ $dataDetail->alamat_pelapor }}" maxlength="200" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        RT<span class="col-red">*</span>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="rt" id="rt" onKeyPress="return isNumberKey(event);" maxlength="3" value="{{ $dataDetail->rt_pelapor }}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        RW<span class="col-red">*</span>
                                        <div class="form-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="rw" id="rw" onKeyPress="return isNumberKey(event);" maxlength="3" value="{{ $dataDetail->rw_pelapor }}" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Provinsi<span class="col-red">*</span></td>
                            <td>
                                <div class="input-group">
                                    <select class="form-control show-tick" id="provinsi" name="provinsi" required>
                                        <option value="31">DKI JAKARTA</option>
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Kota/Kab. Adm<span class="col-red">*</span></td>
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
                            <td>Kecamatan<span class="col-red">*</span></td>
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
                            <th width="150">NIK</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="noktp" id="noktp" value="{{ $dataDetail->niknpwp_pelapor }}" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">NOPOL</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nopol" id="nopol" value="{{ $dataDetail->nopol }}" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Merek</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="merek" id="merek" value="{{ $dataDetail->merekkbm }}" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Tipe</th>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="type" id="type" value="{{ $dataDetail->typekbm }}" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Tahun Pembuatan</th>
                            <td> 
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="thbuat" id="thbuat" value="{{ $dataDetail->thnbuatkbm }}" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        </div>
                    </div>

                    <h4>II. Identitas Pembeli :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-12" style="margin-top: 9px;">
                           <tr>
                                <td>Jenis Pembeli</td>
                                @if($dataDetail->jeniswp_pembeli == 0)
                                <td>
                                    <div class="input-group">
                                        <select class="form-control show-tick" id="pembeli" name="pembeli" onchange="togglePembeli()">
                                            <option disabled>-- Perorangan/Badan --</option>
                                            <option value="0">Orang Pribadi</option>
                                            <option value="1">Badan</option>
                                        </select>
                                    </div>
                                    <div id="divnikpembeli" class="input-group">
                                        <label class="form-label">Nomor Induk Kependudukan (NIK)</label>
                                        <div class="form-line">
                                            <input type="text" class="form-control" id="nikpembeli" name="nikpembeli" onKeyPress="return isNumberKey(event);" placeholder="NIK Pembeli" value="{{ $dataDetail->niknpwp_pembeli }}">
                                        </div>
                                    </div>
                                    <div id="divnpwppembeli" style="display:none">
                                        <label class="form-label">Nomor Pokok Wajib Pajak (NPWP)</label>
                                        
                                        <div class="form-line">
                                            <input type="text" class="form-control" id="npwppembeli" name="npwppembeli" onKeyPress="return isNumberKey(event);" placeholder="NPWP Pembeli" >
                                        </div>

                                    </div>
                                </td>
                                @endif
                               
                                @if($dataDetail->jeniswp_pembeli == 1)
                                <td>
                                    <div class="input-group">
                                        <select class="form-control show-tick" id="pembeli" name="pembeli" onchange="togglePembeli()">
                                            <option disabled>-- Perorangan/Badan --</option>
                                            <option value="0">Orang Pribadi</option>
                                            <option value="1">Badan</option>
                                        </select>
                                    </div>
                                    <div id="divnikpembeli" style="display:none">
                                        <label class="form-label">Nomor Induk Kependudukan (NIK)<span class="col-red">*</span></label>
                                        <div class="form-line">
                                            <input type="text" class="form-control" id="nikpembeli" name="nikpembeli" onKeyPress="return isNumberKey(event);" placeholder="NIK Pembeli">
                                        </div>
                                    </div>
                                    <div id="divnpwppembeli" class="input-group">
                                        <label class="form-label">Nomor Pokok Wajib Pajak (NPWP)<span class="col-red">*</span></label>
                                        <div class="form-line">
                                            <input type="text" class="form-control" id="npwppembeli" name="npwppembeli" onKeyPress="return isNumberKey(event);" placeholder="NPWP Pembeli" value="{{ $dataDetail->niknpwp_pembeli }}">
                                        </div>
                                    </div>
                                </td>
                                @endif
                            </tr>
                            <tr>
                                <td>Nama Pembeli<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="namapembeli" id="namapembeli" value="{{ $dataDetail->nama_pembeli }}" maxlength="100" required>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Alamat Pembeli<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="alamatpembeli" id="alamatpembeli" value="{{ $dataDetail->alamat_pembeli }}" maxlength="200" required>
                                        </div>
                                    </div>
                                    <div class="row">   
                                        <div class="col-sm-6">
                                            RT<span class="col-red">*</span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" class="form-control" name="rtpembeli" id="rtpembeli" value="{{ $dataDetail->rt_pembeli }}" onKeyPress="return isNumberKey(event);" maxlength="3" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            RW<span class="col-red">*</span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" class="form-control" name="rwpembeli" id="rwpembeli" value="{{ $dataDetail->rw_pembeli }}" onKeyPress="return isNumberKey(event);" maxlength="3" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kelurahan<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="kelurahanpembeli" id="kelurahanpembeli" value="{{ $dataDetail->kel_pembeli }}" maxlength="50" required>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kecamatan<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="kecamatanpembeli" id='kecamatanpembeli' value="{{ $dataDetail->kec_pembeli }}" maxlength="50" required>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Kota/Kab. Adm<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="kabkotpembeli" id='kabkotpembeli' value="{{ $dataDetail->dati2_pembeli }}" maxlength="50" required>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Provinsi<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="provinsipembeli" id='provinsipembeli' value="{{ $dataDetail->prov_pembeli }}" maxlength="50" required>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Nomor Ponsel Pembeli<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="ponselpembeli" id='ponselpembeli' value="{{ $dataDetail->ponsel_pembeli }}" onKeyPress="return isNumberKey(event);" maxlength="50" required>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Tanggal Penyerahan<span class="col-red">*</span></td>
                                <td>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="datepicker form-control" placeholder="Please choose a date..." data-dtp="dtp_hxvjg" id="tgl_penyerahan" name="tgl_penyerahan" style="width:43%;display:inline;" required value="{{ date('Y-m-d',strtotime($dataDetail->tgl_penyerahan)) }}">
                                            
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </div>
                    </div>
                    

                    <h4>III Data Pendukung</h4>
                    <hr>
                    
                    @foreach ($dataPendukung as $pendukung)
                    <?php
                    $required_span = $pendukung->mandatory ? '<span class="col-red">*</span>' : '';
                    ?>
                    <div class="row clearfix data-pendukung">
                        <div class="col-xs-3">
                            <?php
                                $src = asset('images/no-image.jpg');
                                $href = '';
                            ?>
                            @foreach($dataPelayanan as $pelayanan)
                                @if($pelayanan->dokumenid == $pendukung->dokumenid)
                                    @if($pelayanan->filetype == 'pdf')
                                        <?php $src = url('images/pdf.png') ?>
                                        <?php $href = url('images/WP/'. auth()->user()->nik_npwp_nokehakiman . 'depepe/' . $pelayanan->filelampiran) ?>
                                    @elseif($pelayanan->filetype == 'xls' || $pelayanan->filetype == 'xlsx')
                                        <?php $src = url('images/excel.png') ?>
                                        <?php $href = url('images/WP/'. auth()->user()->nik_npwp_nokehakiman . 'depepe/' . $pelayanan->filelampiran) ?>
                                    @else
                                        <?php $src = $href = url('images/WP/'. auth()->user()->nik_npwp_nokehakiman . 'depepe/' . $pelayanan->filelampiran) ?>
                                    @endif
                                @endif
                            @endforeach
                            <img src="{{$src}}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung{{$pendukung->dokumenid}}"
                            style="max-width: 80%; max-height: 80px; cursor: pointer;"
                             onclick="upload_dokumen_pendukung('{{$pendukung->dokumenid}}');">
                            <input type="file" name="imagedokumenpendukung{{$pendukung->dokumenid}}" id="imagedokumenpendukung{{$pendukung->dokumenid}}" style="display: none;" accept="image/*;capture=camera"/>
                        </div>
                        <div class="col-xs-9">
                            <p class="m-b-10 font-bold"> {{$pendukung->dokumen}} {!!$required_span!!}</p>
                            <span id="filename-dokumen-pendukung{{$pendukung->dokumenid}}"><a href="{{$href}}" target="_blank">{{$pendukung->dokumen}}</a></span>
                        </div>
                    </div>
                    @endforeach
                    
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
                    <a href="/wp/pkb" class="btn btn-lg bg-red waves-effect">Kembali</a>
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

    function upload_dokumen_pendukung(id) {
        $("#imagedokumenpendukung" + id).trigger("click");
        $("#imagedokumenpendukung" + id).change(function() {
            readURL(this, id)
        })
    }

    $(function() {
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
            },
            submitHandler: function(form){
                $('#modal-loader').modal({backdrop: 'static', keyboard: false});
                form.submit();
            }
        });
        $('#kabkot').val('{{$kd_dati2}}');
        $('#kabkot').selectpicker('refresh');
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
    
    function togglePembeli() {
        let jnsPembeli = $("#pembeli").val();
        $('#divnikpembeli').show();
        $('#divnpwppembeli').hide();
        if(jnsPembeli === '0') {
            $('#nikpembeli').prop('required',true);
            $('#npwppembeli').prop('required',false);
        } else {
            $('#divnpwppembeli').show();
            $('#divnikpembeli').hide();
            $('#nikpembeli').prop('required',false);
            $('#npwppembeli').prop('required',true);
        };
    }
</script>

@endpush
