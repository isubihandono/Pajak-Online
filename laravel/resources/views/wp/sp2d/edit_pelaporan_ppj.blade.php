@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">SURAT PEMBERITAHUAN PAJAK DAERAH (SPTPD) - {{ $title }}</h1>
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
                <form action=<?= url("/wp/{$slug}/update_pelaporan/{$m_sptpd_sp2d->id}") ?> method="post" enctype="multipart/form-data" id="form-pelaporan">
                    @csrf
                    <table class="table table-bordered table-hover">
                        <tr>
                            <th width="150">Tahun Pajak <span style="color: red;">*</span></th>
                            <td>
                                <div class="input-group m-b-0">
                                    <select name="tahunpajak" class="form-control show-tick" id="tahun-pajak-pelaporan" required>
                                        <option value disabled>--Pilih Tahun Pajak--</option>
                                        @for($date = '2014'; $date <= date('Y'); $date++)
                                            <option value="{{ $date }}" {{($m_sptpd_sp2d->tahunpajak==$date) ? "selected":"disabled"}}>
                                                {{ $date }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th width="150">Masa Pajak <span style="color: red;">*</span> </th>
                            <td>
                                <div class="input-group m-b-0">
                                    <select name="masapajak" class="form-control show-tick" id="masa-pajak-pelaporan" required>
                                        <option value disabled>--Pilih Masa Pajak--</option>
                                        @foreach(bulan() as $key => $value)
                                            <option value="{{$key}}" {{($m_sptpd_sp2d->masapajak==$key) ? "selected":"disabled"}}>{{$value}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                        </tr>
                    </table>
                    <hr>

                    <h4>I. Identitas Wajib Pajak :</h4>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="150">Nama Wajib Pajak</th>
                            <td>{{ $object->nama_wp }} </td>
                        </tr>
                        <tr>
                            <th width="150">Alamat Wajib Pajak</th>
                            <td>{{ $object->alamat_wp }}</td>
                        </tr>
                        <tr>
                            <th width="150">NPWPD</th>
                            <td>{{ $object->npwp }}</td>
                        </tr>
                        <tr>
                            <th width="150">NOPD</th>
                            <td>{{ $object->nop }}</td>
                        </tr>
                        <tr>
                            <th width="150">Nama Objek/Usaha</th>
                            <td>{{ $object->nama_op }}</td>
                        </tr>
                        <tr>
                            <th width="150">Alamat Objek Pajak</th>
                            <td> {{ $object->alamat_op }}</td>
                        </tr>
                    </table>

                    <h4>II. Diisi Oleh Pengusaha {{ ucfirst($slug) }} :</h4>
                    <div class="row klasifikasi">
                        <div class="col-md-2">
                            <h4>Klasifikasi Usaha</h4>
                        </div>
                        <div class="col-md-10" style="margin-top: 9px;">
                            @foreach ($klasifikasis as $klasifikasi)
                            <span class="input-group" style="margin-bottom: 0 !important;">
                                <input type="radio" name="klasifikasiusaha" value="{{ $klasifikasi->kdklasifikasi }}" {{ $klasifikasi->kdklasifikasi == $object->kdklasifikasi ? 'checked' : 'disabled' }} class="with-gap" id="ig_radio">
                                <label for="ig_radio"> {{ $klasifikasi->rownum }} {{ $klasifikasi->nama }} </label>
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @if(count($infosptpds) > 0)
                    <h4>Fasilitas</h4>
                    <div class="row clearfix">
                        <div class="col-md-8 col-md-offset-2">
                            <table class="table table-bordered table-striped table-hover">
                                <tr>
                                    <th width="300">Nama :</th>
                                    <th></th>
                                    <th>Satuan</th>
                                </tr>
                                @foreach ($infosptpds as $infosptpd)
                                    @php
                                        $mandatory = $infosptpd->refInfo->mandatory == 1 ? ' <span style="color: red;">*</span>' : '';
                                        $required = $infosptpd->refInfo->mandatory == 1 ? "required" : "";
                                    @endphp
                                    <tr>
                                        <td> {!! $infosptpd->refInfo->nama.$mandatory !!}</td>
                                        <td>
                                            <div class="input-group m-b-0">
                                                <div class="form-line">
                                                    @if ($infosptpd->refInfo->tipe == "TEXT")
                                                    <input class="form-control" name="kodeinfo{{$infosptpd->refInfo->id}}" value="{{$infosptpd->nilai}}" type="text" placeholder="ex: Komputer" {{$required}}>
                                                    @else
                                                    <input class="form-control currency" onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' value="{{$infosptpd->nilai}}" name="kodeinfo{{$infosptpd->refInfo->id}}" type="text">
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $infosptpd->refInfo->satuan }}</td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                    </div>
                    @endif

                    <h4>Data Pembayaran</h4>
                    <div class="row clearfix">
                        <div class="col-md-8 col-md-offset-2">
                            <!--
                            <table class="table table-bordered table-striped table-hover">
                                <tr>
                                    <th width="300">Pembayaran Dari :</th>
                                    <th>Dalam Rupiah (Rp.)</th>
                                </tr>
                                @php $key = 1 @endphp
                                @foreach ($data_pembayarans as $pembayaran)
                                    <tr>
                                        <td> {{ $key }} ) {{ $pembayaran->fasilitas->nama }}</td>
                                        <td>
                                            <div class="input-group m-b-0">
                                                <div class="form-line">
                                                    <input class="form-control currency data-pembayaran" name="datapembayaran{{$pembayaran->fasilitas->kdfasilitas}}" onKeyPress="return isNumberKey(event);" value="{{$pembayaran->jumlah}}" type="text">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @php $key++ @endphp
                                @endforeach
                            </table>
                            -->

                            <table class="table table-bordered table-striped table-hover">
                                <tr>
                                    <th>&nbsp;</th>
                                    <th>
                                        <div class="row">
                                            <div class="col-md-3 text-center">Volume<br>Penjualan(Kwh)</div>
                                            <div class="col-md-3 text-center">Harga<br>Jual</div>
                                            <div class="col-md-3 text-center">Tarif</div>
                                            <div class="col-md-3 text-center">Pajak<br>Terutang</div>
                                        </div>
                                    </th>
                                </tr>
                                
                                @php $key = 1 @endphp
                                @php $sum_pajak_terutang = 0 @endphp
                                @foreach ($data_pembayarans as $pembayaran)

                                @php $sum_pajak_terutang += $pembayaran->volume * $pembayaran->harga_jual * $pembayaran->tarif / 100; @endphp

                               
                                <tr>
                                    <td> {{ $key }} ) {{ $pembayaran->fasilitas->nama }}</td>
                                    <td>
                                        <div class="input-group m-b-0">
                                            <div class="form-line">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <input class="form-control currency data-volume"  id="volume{{ $key }}"name="datapembayaran_volume{{$pembayaran->idfasilitas}}" onKeyPress="return isNumberKey(event);"  onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' value="{{$pembayaran->volume}}"  type="text">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input class="form-control currency data-harga-jual"  id="harga_jual{{ $key }}" name="datapembayaran_harga_jual{{$pembayaran->idfasilitas}}" onKeyPress="return isNumberKey(event);"  onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' value="{{$pembayaran->harga_jual}}"  type="text">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input class="form-control text-right data-tarif"  id="tarif{{$key}}" name="datapembayaran_tarif{{$pembayaran->idfasilitas}}"  value="{{$pembayaran->fasilitas->tarif}}%" value="{{$pembayaran->tarif}}"  type="text" readonly>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input class="form-control currency data-pajak-terutang" id="pajak_terutang{{ $key }}"  name="datapembayaran_pajak_terutang{{$pembayaran->idfasilitas}}"  onKeyPress="return isNumberKey(event);" onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' value="{{$pembayaran->volume * $pembayaran->harga_jual * $pembayaran->tarif / 100}}"  type="text" readonly>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                           
                                        </div>
                                    </td>
                                </tr>
                                @php $key++ @endphp
                                @endforeach
                            </table>

                            <table class="table table-bordered table-striped table-hover">
                                <tr>
                                    <th width="300">Dasar Pengenaan Pajak (DPP)</th>
                                    <td>
                                        <div class="input-group m-b-0">
                                            <div class="form-line">
                                                <input id="dpp" class="form-control currency" name="dasarpengenaanpajak" onKeyPress="return isNumberKey(event);" onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value="' type="text" value="{{$m_sptpd_sp2d->dpp}}" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="300">Pajak Terutang</th>
                                    <td>
                                        <div class="input-group m-b-0">
                                            <div class="form-line">
                                                <input type="hidden" name="tarifpajak" value="{{$tarifpajak->tarifpajak}}">
                                                <input id="pajak-terutang" class="form-control currency" name="pajakterutang" onKeyPress="return isNumberKey(event);" onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' type="text" value="{{$sum_pajak_terutang}}" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="300">Sanksi Administrasi</th>
                                    <td>
                                        <div class="input-group m-b-0">
                                            <div class="form-line">
                                                <input id="sanksi-administrasi" class="form-control currency" name="sanksiadministrasi" onKeyPress="return isNumberKey(event);" onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' type="text" value="{{$m_sptpd_sp2d->sanksiadministrasi}}" readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="300">Jumlah Pajak Yang Telah Dibayar</th>
                                    <td>
                                        <div class="input-group m-b-0">
                                            <div class="form-line">
                                                <input id="jumlah-pajak-yang-telah-dibayar" class="form-control currency" name="jumlahpajakyangtelahdibayar" onKeyPress="return isNumberKey(event);" onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' value="{{$m_sptpd_sp2d->pajaksudahbayar}}" type="text">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="300">Pajak Kurang Bayar</th>
                                    <td>
                                        <div class="input-group m-b-0">
                                            <div class="form-line">
                                                <input id="pajak-kurang-bayar" class="form-control currency" name="pajakkurangbayar" onKeyPress="return isNumberKey(event);" onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' type="text" value="{{$m_sptpd_sp2d->pajakkurangbayar}}"  readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="300">Pajak Lebih Bayar</th>
                                    <td>
                                        <div class="input-group m-b-0">
                                            <div class="form-line">
                                                <input id="pajak-lebih-bayar" class="form-control currency" name="pajaklebihbayar" onKeyPress="return isNumberKey(event);" onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' type="text" value="{{$m_sptpd_sp2d->pajaklebihbayar}}"  readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="300">Pajak Yang Harus Dibayar</th>
                                    <td>
                                        <div class="input-group m-b-0">
                                            <div class="form-line">
                                                <input id="pajak-yang-harus-dibayar" class="form-control currency" name="pajakyangharusdibayar" onKeyPress="return isNumberKey(event);" onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' type="text" value="{{$m_sptpd_sp2d->pajakkurangbayar}}"  readonly>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <h4>III Data Pendukung</h4>
                    <hr>
                    @foreach ($pendukungs as $pendukung)
                        <div class="row clearfix data-pendukung">
                            <div class="col-xs-3">
                                <?php
                                    $src = asset('images/no-image.jpg');
                                    $href = '';
                                ?>
                                @if($pendukung->filelampiran != null)
                                    @if($pendukung->filetype == 'pdf')
                                        <?php $src = url('images/pdf.png') ?>
                                        <?php $href = url('images/WP/'. auth()->user()->nik_npwp_nokehakiman . 'depepe/' . $pendukung->filelampiran) ?>
                                    @elseif($pendukung->filetype == 'xls' || $pendukung->filetype == 'xlsx')
                                        <?php $src = url('images/excel.png') ?>
                                        <?php $href = url('images/WP/'. auth()->user()->nik_npwp_nokehakiman . 'depepe/' . $pendukung->filelampiran) ?>
                                    @else
                                        <?php $src = $href = url('images/WP/'. auth()->user()->nik_npwp_nokehakiman . 'depepe/' . $pendukung->filelampiran) ?>
                                    @endif
                                @endif
                                <img src="{{$src}}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung{{$pendukung->idpendukung}}"
                                style="max-width: 80%; max-height: 80px; cursor: pointer;"
                                 onclick="upload_dokumen_pendukung('{{$pendukung->idpendukung}}');">
                                <input type="file" name="imagedokumenpendukung{{$pendukung->idpendukung}}" id="imagedokumenpendukung{{$pendukung->idpendukung}}" style="display: none;" accept="image/*;capture=camera" />
                            </div>
                            <div class="col-xs-9">
                                <p class="m-b-10 font-bold"> {{$pendukung->deskripsi}} </p>
                                <span id="filename-dokumen-pendukung{{$pendukung->idpendukung}}"><a href="{{$href}}" target="_blank">{{$pendukung->filelampiran}}</a></span>
                            </div>
                        </div>
                    @endforeach
                    <div class="row">
                        <div class="col-md-2">
                            <p class="font-bold">Syarat dan Ketentuan</p>
                        </div>
                        <div class="col-md-8 col-sm-10">
                            <div style="height: 200px; overflow-y: scroll; font-size: 11px; text-align: justify;">
                                <p>
                                    BERDASARKAN PERMOHONAN AKUN PAJAK ONINE YANG SAYA AJUKAN DAN DATA/INFORMASI/ KETERANGAN YANG TELAH SAYA ISI SERTA JELASKAN DALAM FORMULIR REGISTRASI APLIKASI PAJAK ONLINE (UNTUK SELANJUTNYA DISEBUT SEBAGAI DATA), MAKA DENGAN INI SAYA MENYATAKAN SEBAGAI BERIKUT: <br>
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
                        </ul>
                    </div>
                    <hr>
                    <a href="/wp/{{$slug}}" class="btn btn-lg bg-red waves-effect">Kembali</a>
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
@endsection

@push('style')
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
@endpush

@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<script>
    /*
    $(document).on("keyup", ".data-pembayaran", function() {
        var sum = 0;
        $(".data-pembayaran").each(function() {
            sum += clean_number($(this).val());
        });
        $("#dpp").val(clean_number(sum));
        tarifpajak = '{{$tarifpajak->tarifpajak}}';
        $("#pajak-terutang").val(sum / 100 * tarifpajak);

        perhitungan_pajak();

        get_jumlah_pajak_yang_telah_dibayar()
    });
    */

    $(document).on("keyup", ".data-volume, .data-harga-jual",  function(e) {
        var sum_dpp = 0;
        var sum_volume = 0;
        var sum_harga_jual = 0;
        var sum_pajak_terutang = 0;
        var tarif_pajak_row = 0;
        var target = e.target.id.charAt(e.target.id.length - 1);
        var count = '{{count($fasilitases)}}';
        
        for(var i = 1; i <= count; i++ ){
            sum_volume = clean_number($("#volume"+i).val());
            sum_harga_jual = clean_number($("#harga_jual"+i).val());
            tarifpajak = $("#tarif"+i).val().replace("%", "");
            sum_dpp += sum_volume * sum_harga_jual;
            sum_pajak_terutang += sum_volume * sum_harga_jual / 100 * tarifpajak;

            $("#dpp").val(clean_number(sum_dpp));
            $("#pajak-terutang").val(sum_pajak_terutang);

            if(i == target){
                var volume = clean_number($("#volume"+i).val());
                var harga_jual = clean_number($("#harga_jual"+i).val());
                var sum_row = volume * harga_jual / 100 * tarifpajak;
                var pajak_terutang = clean_number($("#pajak_terutang"+i).val(sum_row));
            }
        }

        perhitungan_pajak();

        jumlah_pajak_telah_dibayar();
        

    });

    $('#form-pelaporan').validate({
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
        invalidHandler: function(event, validator) {
            swal("Perhatian", "Kolom bertanda (*) harus diisi!\ndan Anda harus menyetujui Syarat dan Ketentuan untuk melanjutkan!", "error");
        },
        submitHandler: function(form) {
            if ($("#agree")[0].checked == false) {
                swal("Perhatian", "Anda Harus Menyetujui Untuk Melanjutkan", "error");
            } else {
                $('#modal-loader').modal({backdrop: 'static', keyboard: false});
                form.submit();
            }
        }
    });

    $(document).on("keyup", "#jumlah-pajak-yang-telah-dibayar", function() {
        perhitungan_pajak();
    })

    $(document).on("keyup", "#sanksi-administrasi", function() {
        perhitungan_pajak();
    })

    function perhitungan_pajak() {
        var pajakTerutang = clean_number($("#pajak-terutang").val());
        var jumlahPajakYangTelahDibayar = clean_number($("#jumlah-pajak-yang-telah-dibayar").val());
        var sanksiAdministrasi = clean_number($("#sanksi-administrasi").val());
        var kurangBayar = (pajakTerutang + sanksiAdministrasi) - jumlahPajakYangTelahDibayar;
        var lebihBayar = jumlahPajakYangTelahDibayar - (pajakTerutang + sanksiAdministrasi);
        $("#pajak-kurang-bayar").val(Math.max(0, kurangBayar));
        $("#pajak-lebih-bayar").val(Math.max(0, lebihBayar));
        $("#pajak-yang-harus-dibayar").val(Math.max(0, kurangBayar));
    }

    function clean_number(numb) {
        var x = parseInt(String(numb).replace(/\./gi, ''));
        if (x > 0) {
            return x;
        } else {
            return 0;
        }
    }

    $(function() {
        $('.currency').inputmask('decimal', {
            'alias': 'numeric',
            'groupSeparator': '.',
            'autoGroup': true,
            'digits': 0,
            'radixPoint': ",",
            'digitsOptional': false,
            'allowMinus': false
        });

        $('.form-line').removeClass('focused');
    });

    $('#masa-pajak-pelaporan').on('change', function() {
        checkmasapajak(this);
    });

    $('#tahun-pajak-pelaporan').on('change', function() {
        checkmasapajak(this);
    });

    function upload_dokumen_pendukung(id) {
        $("#imagedokumenpendukung" + id).trigger("click");
        $("#imagedokumenpendukung" + id).change(function() {
            readURL(this, id)
        })
    }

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
                    if (input.files[0].size > 3145728) {
                        swal("Perhatian", "File yang di input tidak boleh lebih dari 3MB.", "error");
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

    function get_jumlah_pajak_yang_telah_dibayar() {
        var nop = '{{ $object->nop }}';
        var masapajak = $('#masa-pajak-pelaporan').val();
        var tahunpajak = $('#tahun-pajak-pelaporan').val();
        $.ajax({
                url: '/wp/{{$slug}}/' + nop + '/' + masapajak + '/' + tahunpajak + '/jumlah-pajak-yang-telah-dibayar',
                type: 'GET',
                dataType: 'json'
            })
            .done(function(data) {
                console.log(data)
                if (data.jumlahbayar > 0) {
                    $("#jumlah-pajak-yang-telah-dibayar").val(data.jumlahbayar);
                } else {
                    $("#jumlah-pajak-yang-telah-dibayar").val(0);
                }
            })
            .fail(function(data) {
                console.log(data);
            })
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
</script>

@endpush
