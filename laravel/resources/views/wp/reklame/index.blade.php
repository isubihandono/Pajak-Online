@extends('layouts.homebsb')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0">
            <h1 class="font-24">{{ $title }}</h1>
        </div>
    </div>
@endsection

@section('content')
    @include('common.status')
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="body">
                    <ul class="nav nav-tabs tab-nav-right col-blue" role="tablist">
                        <li class="active"><a href="#objekpajak" data-toggle="tab" class="col-blue"><i
                                    class="far fa-list-alt"></i>&nbsp;&nbsp;Objek Pajak</a></li>
                        <li><a href="#pembayaran" data-toggle="tab" class="col-blue"><i
                                    class="fas fa-hand-holding-usd"></i>&nbsp;&nbsp;Pembayaran</a></li>
                        <li><a href="#pelayanan" data-toggle="tab" class="col-blue"><i
                                    class="far fa-comments"></i>&nbsp;&nbsp;Pelayanan</a></li>
                    </ul>
                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane fade in active" id="objekpajak">
                            <div class="">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <button class="btn bg-cyan waves-effect pull-right" type="button"
                                            data-toggle="collapse" data-target="#collapseExample" aria-expanded="true"
                                            aria-controls="collapseExample">
                                            Pencarian
                                        </button>
                                        <button class="btn bg-info btn-export-excel waves-effect pull-right m-l-10 m-r-10"
                                            title="Export excel hasil pencarian" type="button">
                                            Export Excel
                                        </button>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="collapse " id="collapseExample" aria-expanded="true" style="">
                                            <div class="panel p-b-2 m-b-2">
                                                <form action="" method="POST" id="filter-objek-pajak"
                                                    name="filter-objek-pajak">
                                                    @csrf
                                                    <div class="row clearfix">
                                                        <div class="col-md-3 p-b-0 m-b-0">
                                                            <b>NOPD</b>
                                                            <div class="input-group">
                                                                <span class="input-group-addon">
                                                                    <i class="material-icons">rate_review</i>
                                                                </span>
                                                                <div class="form-line">
                                                                    <input type="text" id="filter-nopd"
                                                                        name="filter_nopd" class="form-control only-number"
                                                                        placeholder="Cth: 3121321321">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 p-b-0 m-b-0">
                                                            <b>SKPD</b>
                                                            <div class="input-group">
                                                                <span class="input-group-addon">
                                                                    <i class="material-icons">filter_9_plus</i>
                                                                </span>
                                                                <div class="form-line">
                                                                    <input type="text" id="filter-skpd"
                                                                        name="filter_skpd" class="form-control only-number"
                                                                        placeholder="Cth: 41231321321321">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 p-b-0 m-b-0">
                                                            <b>Alamat Pasang</b>
                                                            <div class="input-group">
                                                                <span class="input-group-addon">
                                                                    <i class="material-icons">directions</i>
                                                                </span>
                                                                <div class="form-line">
                                                                    <input type="text" id="filter-alamatpasang"
                                                                        name="filter_alamatpasang" class="form-control date"
                                                                        placeholder="Cth: JL. Abdul Muis 66">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 p-b-0 m-b-0">
                                                            <b>Masa Berlaku</b>
                                                            <div class="input-group p-b-0 m-b-0">
                                                                <div class="col-md-12 col-lg-12 margin-0 padding-0 p-b-0">
                                                                    <div class="col-md-6 margin-o p-l-0 p-r-5">
                                                                        <div class="form-line">
                                                                            <input type="text" id="filter-date_start"
                                                                                name="filter_date_start"
                                                                                class="form-control date-picker"
                                                                                placeholder="Tanggal A">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6 margin-0 p-l-0 p-r-0 p-b-0">
                                                                        <div class="form-line">
                                                                            <input type="text" id="filter-date_end"
                                                                                name="filter_date_end"
                                                                                class="form-control date-picker"
                                                                                placeholder="Tanggal B">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 p-b-0 m-b-0">
                                                            <b>Teks Reklame</b>
                                                            <div class="input-group">
                                                                <span class="input-group-addon">
                                                                    <i class="material-icons">text_format</i>
                                                                </span>
                                                                <div class="form-line">
                                                                    <input type="text" id="filter-teks"
                                                                        name="filter_teks" class="form-control date"
                                                                        placeholder="Cth: Teks Reklame">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 p-b-0 m-b-0">
                                                            <b>Jatuh Tempo</b>
                                                            <div class="input-group">
                                                                <div class="col-md-12 col-lg-12 margin-0 padding-0">
                                                                    <div class="col-md-4 p-l-0 m-l-0">
                                                                        {{-- <input type="checkbox" id="filter-keterlambatan_3"
                                                                            name="filter_keterlambatan_3"
                                                                            class="filled-in chk-col-deep-orange"
                                                                            checked />
                                                                        <label for="filter-keterlambatan_3">> 3
                                                                            Bulan</label> --}}
                                                                            <input name="filter_keterlambatan" type="radio" id="filter_bdu" class="radio-col-deep-orange" value="bdu">
                                                                            <label for="filter_bdu">BDU</label>
                                                                    </div>
                                                                    <div class="col-md-4 p-l-0 m-l-0">
                                                                        {{-- <input type="checkbox" id="filter-keterlambatan_2"
                                                                            name="filter_keterlambatan_2"
                                                                            class="filled-in chk-col-orange" checked />
                                                                        <label for="filter-keterlambatan_2">> 2
                                                                            Bulan</label> --}}
                                                                            <input name="filter_keterlambatan" type="radio" id="filter_1" class="radio-col-orange" value="1">
                                                                            <label for="filter_1">< 1 Bulan</label>
                                                                    </div>
                                                                    <div class="col-md-4 p-l-0 m-l-0">
                                                                        {{-- <input type="checkbox" id="filter-keterlambatan_1"
                                                                            name="filter_keterlambatan_1"
                                                                            class="filled-in chk-col-amber" checked />
                                                                        <label for="filter-keterlambatan_1">> 1
                                                                            Bulan</label> --}}
                                                                            <input name="filter_keterlambatan" type="radio" id="filter_2" class="radio-col-amber" value="2">
                                                                            <label for="filter_2">< 2 Bulan</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12 p-b-0 m-b-0">
                                                    <button class="btn bg-cyan waves-effect pull-right btn-cari-objek"
                                                        type="button">
                                                        Cari
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 col-lg-12 m-b-0 b-t-0 p-b-0" style="display:flex !important;">
                                    <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1 m-l-0 m-b-0 p-b-0">
                                        <div class="demo-color-box bg-deep-orange">
                                        </div>
                                    </div>
                                    <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10 m-l-0 m-b-0 p-b-0">
                                        <span class="font-bold font-italic font-13">
                                            Menandakan Objek Pajak Reklame Anda Telah BDU
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-12 m-b-0 b-t-0 p-b-0" style="display:flex !important;">
                                    <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1 m-l-0 m-b-0 p-b-0">
                                        <div class="demo-color-box bg-orange">
                                        </div>
                                    </div>
                                    <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10 m-l-0 m-b-0 p-b-0">
                                        <span class="font-bold font-italic font-13">
                                            Menandakan Objek Pajak Reklame Anda Akan Jatuh Tempo dalam waktu 1 Bulan
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-12 m-b-0 b-t-0 p-b-0" style="display:flex !important;">
                                    <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1 m-l-0 m-b-0 p-b-0">
                                        <div class="demo-color-box bg-amber">
                                        </div>
                                    </div>
                                    <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10 m-l-0 m-b-0 p-b-0">
                                        <span class="font-bold font-italic font-13">
                                            Menandakan Objek Pajak Reklame Anda Akan Jatuh Tempo dalam waktu 2 Bulan
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover dataTable"
                                    id="reklame-table">
                                    <thead>
                                        <tr>
                                            <th width="20">No</th>
                                            <th>NOPD / SKPD Akhir</th>
                                            <th>Luas</th>
                                            <th>Alamat Pasang</th>
                                            <th>Teks</th>
                                            <th>Masa Berlaku</th>
                                            <th width="80">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- @if (!empty($objects))
                                        @foreach ($objects as $object)
                                            <tr style="{{ \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($object->akhirpasang), false) < 0 ? 'background-color:#fc7676;' : '' }}">
                                                <td></td>
                                                <td>{{$object->nopd}}</td>
                                                <td>{!!$object->luas!!}</td>
                                                <td>{{$object->alamat_pasang}}</td>
                                                <td>{{$object->teks}}</td>
                                                <td>{{ \Carbon\Carbon::parse($object->akhirpasang)->format('Y-m-d')}}</td>
                                                <td class="text-center">
                                                    <a href="javascript:void(0);" title="detail" onclick="detail_object('{{ $object->nopd }}');" id="waitingState-{{$object->nopd}}"><i class="glyphicon glyphicon-th-list"></i></a>
                                                    <img src="{{asset('images/loads.gif')}}" alt="Loading" style="display:none;" id="loadingState-{{$object->nopd}}">
                                                    @if (\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($object->akhirpasang), false) < 0)
                                                        <a href="{{ url('wp/reklame/perpanjangan/'.(base64_encode($object->nopd.'_nopd')).'/26') }}" title="buat perpanjangan" ><i class="glyphicon glyphicon-open-file"></i></a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif --}}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div role="tabpanel" class="tab-pane fade in" id="pembayaran">
                            <div class="row clearfix">
                                <div class="col-md-12">
                                    <label class="form-label" for="user-group">Nama Objek Pajak</label>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <select name="nopd" class="form-control show-tick" data-live-search="true"
                                                id="nopd" onchange="update_dtpembayaran();">
                                                @if (!empty($objects))
                                                    <option value=""></option>
                                                    @foreach ($objects as $object)
                                                        <option value="{{ $object->nopd }}">{{ $object->nopd }} -
                                                            {{ $object->pemilik }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover dataTable"
                                            id="pembayaran-table" width="100%">
                                            <thead>
                                                <tr>
                                                    <th width="20">No</th>
                                                    <th>Nomor SKPD</th>
                                                    <th>Teks</th>
                                                    <th>Alamat Pasang</th>
                                                    <th>Luas</th>
                                                    <th>Nilai Ketetapan</th>
                                                    <th>Status Bayar</th>
                                                    <th>Jenis</th>
                                                    <th width="80">Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div role="tabpanel" class="tab-pane fade in" id="pelayanan">
                            <div class="row clearfix">
                                <div class="col-md-12">
                                    <div class="pull-right m-r-15">
                                        <a href="javascript:void(0);" class="btn btn-primary waves-effect"
                                            id="pelayananbuttonperpanjanganreklame" onClick="tambah();"
                                            style="display:none"> Tambah</a>

                                        <a href="{{ url('wp/reklame/objekbaru/25') }}"
                                            class="btn btn-primary waves-effect" id="pelayananobjekbarureklame"
                                            style="display:none"> Tambah </a>

                                        <a href="javascript:void(0);" class="btn btn-primary waves-effect"
                                        id="pelayananbuttonpembetulanreklame" onClick="tambah();"
                                        style="display:none"> Tambah</a>
                                        <a href="{{ url('wp/reklame/biro/baru') }}" class="btn btn-primary waves-effect"
                                            id="pelayananbuttonbirobaru"
                                            style="display:none"> Tambah</a>
                                        <a href="javascript:void(0);" class="btn btn-primary waves-effect"
                                            id="pelayananbuttonbiroperpanjang" onClick="perpanjanganBiro();"
                                            style="display:none"> Tambah</a>

                                        <a href="{{ url('wp/reklame/simulasi/reklame') }}" class="btn btn-primary waves-effect"
                                            id="simulasiperhitunganpajakreklame"
                                            style="display:none"> Tambah</a>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label" for="user-group">Jenis Pelayanan</label>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <select name="pelayananid" class="form-control show-tick"
                                                data-live-search="true" onchange="showButton();" id="pelayananid">
                                                <option value="">--- Pilih Jenis Pelayanan ---</option>
                                                @if (count($jenisPelayanan))
                                                    @foreach ($jenisPelayanan as $pelayanan)
                                                        <option value="{{ $pelayanan->pelayananid }}">
                                                            {{ $pelayanan->pelayananid }} - {{ $pelayanan->pelayanan }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover dataTable"
                                            id="pelayanan-table" width="100%">
                                            <thead>

                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============== MODAL DIALOGUE ==================== -->

    <!-- DETAIL OBJECT -->
    <div class="modal fade" id="reklame-detail" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header">
                    <h4 class="modal-title">SURAT PENDAFTARAN OBJEK PAJAK DAERAH (SPOD) - PAJAK REKLAME </h4>
                </div>
                <div class="modal-body">
                    <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN
                        DAERAH</h3>
                    <h4 class="text-center">JALAN ABDUL MUIS NO.66 TELP. 3865580-85 Fax. 3865788 Jakarta 10160</h4>
                    <hr>
                    <p>
                    <h4>I. Data Wajib Pajak </h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">Nama Wajib Pajak</th>
                            <td> {{ $user->nama }} </td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td> {{ $user->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Kodya/Kabupaten</th>
                            <td {{ $user->kabkot }}</td>
                        </tr>
                        <tr>
                            <th>Kecamatan</th>
                            <td> {{ $user->kecamatan }}</td>
                        </tr>
                        <tr>
                            <th>Kelurahan</th>
                            <td> {{ $user->kelurahan }}</td>
                        </tr>
                        <tr>
                            <th>No. Telp/Fax</th>
                            <td> {{ $user->telp }}</td>
                        </tr>
                        <tr>
                            <th>NIK / NPWP</th>
                            <td> {{ $user->nik_npwp_nokehakiman }}</td>
                        </tr>
                    </table>
                    <h4>II. Data Objek Pajak </h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                        <tr>
                            <th>Teks Reklame</th>
                            <td id="teks"></td>
                        </tr>
                        <tr>
                            <th>Alamat Pasang</th>
                            <td id="alamat_pasang"></td>
                        </tr>
                        <tr>
                            <th>Luas</th>
                            <td id="luas"></td>
                        </tr>
                        <tr>
                            <th>Jenis Reklame</th>
                            <td id="namajenis"></td>
                        </tr>
                        <tr>
                            <th>Kewenangan</th>
                            <td id="unit_kewenangan"></td>
                        </tr>
                        <tr>
                            <th>Deskripsi Reklame</th>
                            <td id="desc_streklame"></td>
                        </tr>
                        <tr>
                            <th>Kantor Tempat Pelayanan Verifikasi</th>
                            <td id="unitkerja"></td>
                        </tr>
                        </tr>
                    </table>
                    <h3>III. Histori Objek Pajak </h3>
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover dataTable" id="histori-table"
                            width="100%">
                            <thead>
                                <tr>
                                    <th>Kode Daftars</th>
                                    <th>No Penetapan</th>
                                    <th>Tanggal Terbit</th>
                                    <th>Text</th>
                                    <th>Pasang Awal</th>
                                    <th>Pasang Akhir</th>
                                    <th>Luas</th>
                                    <th>Muka</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-red col-white btn-link waves-effect"
                        data-dismiss="modal">TUTUP</button>
                </div>
            </div>
        </div>
    </div>

    <!-- DETAIL OBJECT PELAYANAN -->
    <div class="modal fade" id="reklame-pelayanan-detail" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">SURAT PENDAFTARAN OBJEK PAJAK DAERAH (SPOD) - PAJAK REKLAME </h4>
                </div>
                <div class="modal-body">
                    <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN
                        DAERAH</h3>
                    <h4 class="text-center">JALAN ABDUL MUIS NO.66 TELP. 3865580-85 Fax. 3865788 Jakarta 10160</h4>
                    <hr>
                    <p>
                    <h4>I. Data Wajib Pajak </h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">Nama Wajib Pajak</th>
                            <td> {{ $user->nama }} </td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td> {{ $user->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Kodya/Kabupaten</th>
                            <td {{ $user->kabkot }}</td>
                        </tr>
                        <tr>
                            <th>Kecamatan</th>
                            <td> {{ $user->kecamatan }}</td>
                        </tr>
                        <tr>
                            <th>Kelurahan</th>
                            <td> {{ $user->kelurahan }}</td>
                        </tr>
                        <tr>
                            <th>No. Telp/Fax</th>
                            <td> {{ $user->telp }}</td>
                        </tr>
                        <tr>
                            <th>NIK / NPWP</th>
                            <td> {{ $user->nik_npwp_nokehakiman }}</td>
                        </tr>
                    </table>
                    <h4>II. Data Objek Pajak </h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                        <tr>
                            <th>Teks Reklame</th>
                            <td id="pelayanan_teks"></td>
                        </tr>
                        <tr>
                            <th>Alamat Pasang</th>
                            <td id="pelayanan_alamat_pasang"></td>
                        </tr>
                        <tr>
                            <th>Awal Pemasangan</th>
                            <td id="pelayanan_pasang_awal"></td>
                        </tr>
                        <tr>
                            <th>Akhir Pemasangan</th>
                            <td id="pelayanan_pasang_akhir"></td>
                        </tr>
                        <tr>
                            <th>Luas</th>
                            <td id="pelayanan_luas"></td>
                        </tr>
                        <tr>
                            <th>Jumlah Muka</th>
                            <td id="pelayanan_muka"></td>
                        </tr>
                        <tr>
                            <th>Kantor Tempat Pelayanan Verifikasi</th>
                            <td id="pelayanan_unitkerja"></td>
                        </tr>
                        </tr>
                    </table>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-red col-white btn-link waves-effect"
                        data-dismiss="modal">TUTUP</button>
                </div>
            </div>
        </div>
    </div>

    <!-- DETAIL OBJECT -->
    <div class="modal fade" id="reklame-detail" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">SURAT PENDAFTARAN OBJEK PAJAK DAERAH (SPOD) - PAJAK REKLAME </h4>
                </div>
                <div class="modal-body">
                    <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN
                        DAERAH</h3>
                    <h4 class="text-center">JALAN ABDUL MUIS NO.66 TELP. 3865580-85 Fax. 3865788 Jakarta 10160</h4>
                    <hr>
                    <p>
                    <h4>I. Data Wajib Pajak </h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">Nama Wajib Pajak</th>
                            <td> {{ $user->nama }} </td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td> {{ $user->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Kodya/Kabupaten</th>
                            <td {{ $user->kabkot }}</td>
                        </tr>
                        <tr>
                            <th>Kecamatan</th>
                            <td> {{ $user->kecamatan }}</td>
                        </tr>
                        <tr>
                            <th>Kelurahan</th>
                            <td> {{ $user->kelurahan }}</td>
                        </tr>
                        <tr>
                            <th>No. Telp/Fax</th>
                            <td> {{ $user->telp }}</td>
                        </tr>
                        <tr>
                            <th>NIK / NPWP</th>
                            <td> {{ $user->nik_npwp_nokehakiman }}</td>
                        </tr>
                    </table>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-red col-white btn-link waves-effect"
                        data-dismiss="modal">TUTUP</button>
                </div>
            </div>
        </div>
    </div>

    <!-- DETAIL INFO -->
    <div class="modal fade" id="message-info" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">DETAIL INFORMASI </h4>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">Pesan</th>
                            <td id="pesan_verifikasi"></td>
                        </tr>
                        <tr>
                            <th>Tanggal Verifikasi</th>
                            <td id="tgl_verifikasi"></td>
                        </tr>
                        <tr>
                            <th>NIP Pemroses</th>
                            <td id="nip_approve"></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <!-- JQuery DataTable Css -->
    <link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}"
        rel="stylesheet">
    <!-- Bootstrap Select Css -->
    <link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
    <link
        href="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
        rel="stylesheet">
@endpush

@push('script')
    <!-- Jquery DataTable Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-datatable/jquery.dataTables.js"></script>
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js">
    </script>
    <!-- Select Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/momentjs/moment.js"></script>
    <script src="{{ asset('template/adminbsb') }}/plugins/momentjs/moment-with-locales.js"></script>

    <script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
    <script
        src="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js">
    </script>
    <!-- Custom JS -->


    <script type="text/javascript">
        var t;
        $(function() {


            $('.date-picker').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                clearButton: true,
                weekStart: 1,
                time: false,
                // maxDate: moment()
            });

            t = $('#reklame-table').DataTable({
                dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
                responsive: true,
                serverSide: true,
                processing: true,
                destroy: true,
                columnDefs: [{
                        searchable: false,
                        orderable: false,
                        targets: 0
                    },
                    {
                        className: "text-center",
                        targets: 6
                    },
                    {
                        className: "text-center",
                        targets: 5
                    },
                    {
                        className: "text-center",
                        targets: 2
                    }
                ],
                ajax: {
                    url: "{{ url('wp/reklame/get_objek_pajak_pengguna') }}",
                    dataType: "json",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}"
                    }
                },
                "language": {
                    "lengthMenu": "Menampilkan _MENU_ Per Halaman",
                    "zeroRecords": "Tidak ada data",
                    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                    "infoEmpty": "Tidak ada data",
                    "search": "Pencarian:",
                    "paginate": {
                        "previous": "Halaman Sebelumnya",
                        "next": "Halaman Selanjutnya",
                    },
                    "processing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>'

                },
                "createdRow": function(row, data, dataIndex) {
                    var diff = moment().diff(moment(data['pasang_akhir']), 'months', true);
                    if (diff >= 0) {
                        $(row).addClass('bg-deep-orange');
                    } else if (diff <= 0 && diff >= -1) {
                        $(row).addClass('bg-orange');
                    } else if (diff <= 1 && diff >= -2) {
                        $(row).addClass('bg-amber');
                    }
                },
                columns: [{
                        data: "no",
                        searchable: false,
                        orderable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: "nopd",
                        render: function(data, type, row, meta) {
                            return '<span class="font-bold font-13 text-info" title="Nomor Objek Pajak Daerah">[' +
                                data +
                                ']</span><br><span class="font-12" title="Nomor SKPD Terakhir">' +
                                row['nomorpenetapan'] + '</span>';
                        }
                    },
                    {
                        data: "luas"
                    },
                    {
                        data: "alamat_pasang",
                        render: function(data, type, row, meta) {
                            return '<span class="font-bold font-13 text-info" title="Pemilik Objek Pajak">[' +
                                row['pemilik'] +
                                ']</span><br><span class="font-12" title="Alamat Pemasangan">' +
                                data + '</span>';
                        }
                    },
                    {
                        data: "teks"
                    },
                    {
                        data: "pasang_akhir",
                        render: function(data, type, row, meta) {
                            // console.log(moment().diff(moment(data), 'months', true));
                            return '<span class="font-bold font-13">' + moment(data).format('ll') +
                                '</span><br><span class="label bg-light-blue">' + moment(data)
                                .fromNow() + '</span>';
                        }
                    },
                    {
                        data: "nopd",
                        searchable: false,
                        orderable: false,
                        render: function(data, type, row, meta) {
                            var asset_url = "{{ asset('images/loads.gif') }}";
                            // var enc_nopd = btoa(data+"_nopd");
                            var encoded_nopd =
                                "{{ url('wp/reklame/perpanjangan/') }}"+"/"+btoa(data+"_nopd")+"/26";
                            // $object->nopd.'_nopd'
                            return '<a href="javascript:void(0);" title="detail" onclick="detail_object(`' +
                            data + '`);" id="waitingState-' + data +
                                '"><i class="glyphicon glyphicon-th-list"></i></a><img src="' +
                                asset_url +
                                '" alt="Loading" style="display:none;" id="loadingState-' + data +
                                '">' + (moment().diff(moment(row['pasang_akhir']), 'days', true) >
                                    0 ? '<a class="p-l-5" href="' + encoded_nopd +
                                    '" title="Buat Perpanjangan" ><i class="glyphicon glyphicon-open-file"></i></a>' :
                                    '');
                        }
                    }
                ]
            });
            // t.on('order.dt search.dt', function() {
            //     t.column(0, {
            //         search: 'applied',
            //         order: 'applied'
            //     }).nodes().each(function(cell, i) {
            //         cell.innerHTML = i + 1;
            //     });
            // }).draw();
            // update_dtpembayaran();
            // update_dtpelayanan();
        })

        var table = $('#pembayaran-table').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
            responsive: true,
            serverSide: true,
            processing: true,
            "language": {
                "lengthMenu": "Menampilkan _MENU_ Per Halaman",
                "zeroRecords": "Tidak ada data",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data",
                "search": "Pencarian:",
                "paginate": {
                    "previous": "Halaman Sebelumnya",
                    "next": "Halaman Selanjutnya",
                },
            },
            ajax: {
                url: "{{ url('get_dtempty') }}",
                dataType: "json",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}"
                }
            },
            columns: [{
                    data: "no",
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: "no_skpd"
                },
                {
                    data: "teks"
                },
                {
                    data: "alamat_pasang"
                },
                {
                    data: "luas"
                },
                {
                    data: "total_bayar"
                },
                {
                    data: "status_bayar"
                },
                {
                    data: "jenis_surat"
                },
                {
                    data: "keterangan",
                    searchable: false,
                    orderable: false
                }
            ]
        });

        var pelayanantable = $('#pelayanan-table').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
            responsive: true,
            serverSide: true,
            processing: true,
            // destroy:true,
            colReorder: true,
            "language": {
                "lengthMenu": "Menampilkan _MENU_ Per Halaman",
                "zeroRecords": "Tidak ada data",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data",
                "search": "Pencarian:",
                "paginate": {
                    "previous": "Halaman Sebelumnya",
                    "next": "Halaman Selanjutnya",
                },
                    "processing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>'
            },
            ajax: {
                url: "{{ url('get_dtempty') }}",
                dataType: "json",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}"
                }
            },
            columns: [{
                    data: "no",
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    },
                    title:'No'
                },
                // {
                //     data: "nop"
                // },
                {
                    data: "no_ketetapan_lama",
                    render: function(data, type, row, meta) {
                        return (data == null || data == 0) ? '-' : data;
                    },
                    title:'No Ketetapan Lama'
                },
                {
                    data: "no_ketetapan_baru",
                    render: function(data, type, row, meta) {
                        return (data == null || data == 0) ? '-' : data;
                    },
                    title:'No Ketetapan Baru'
                },
                {
                    data: "wajib_pajak",
                    title:'Wajib Pajak'
                },
                {
                    data: "lokasi",
                    render: function(data, type, row, meta) {
                        return (data == null || data == 0) ? '-' : data;
                    },
                    title:'Lokasi'
                },
                {
                    data: "teksreklame",
                    title:'Teks'
                },
                {
                    data: "keteranganreklame",
                    title:'Jenis'
                },
                {
                    data: "tglpasangbaru",
                    title:'Masa Pajak'
                },
                {
                    data: "tglkirimkode",
                    title:'Tgl Kirim'
                },
                {
                    data: "tgl_approval",
                    title:'Tgl Terima'
                },
                {
                    data: "status",
                    title:'Status'
                },
                {
                    data: "keterangan",
                    searchable: false,
                    orderable: false,
                    title:'Keterangan'
                },
                {
                    data: "survei",
                    searchable: false,
                    orderable: false,
                    title:'Survei Kepuasan Pelayanan'
                }
            ]
        });

        $('.btn-cari-objek').click(function() {
            t.destroy();
            t = $('#reklame-table').DataTable({
                dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
                responsive: true,
                serverSide: true,
                processing: true,
                destroy: true,
                columnDefs: [{
                        searchable: false,
                        orderable: false,
                        targets: 0
                    },
                    {
                        className: "text-center",
                        targets: 6
                    },
                    {
                        className: "text-center",
                        targets: 5
                    },
                    {
                        className: "text-center",
                        targets: 2
                    }
                ],
                ajax: {
                    url: "{{ url('wp/reklame/get_objek_pajak_pengguna') }}",
                    dataType: "json",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        type: "filter",
                        filter: $('#filter-objek-pajak').serializeArray().reduce(function(json, {
                            name,
                            value
                        }) {
                            json[name] = value;
                            return json;
                        }, {})
                    },
                    // processData: false,
                    // contentType: false,
                },
                "language": {
                    "lengthMenu": "Menampilkan _MENU_ Per Halaman",
                    "zeroRecords": "Tidak ada data",
                    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                    "infoEmpty": "Tidak ada data",
                    "search": "Pencarian:",
                    "paginate": {
                        "previous": "Halaman Sebelumnya",
                        "next": "Halaman Selanjutnya",
                    },
                    "processing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>'

                },
                "createdRow": function(row, data, dataIndex) {
                    var diff = moment().diff(moment(data['pasang_akhir']), 'months', true);
                    if (diff >= 0) {
                        $(row).addClass('bg-deep-orange');
                    } else if (diff <= 0 && diff >= -1) {
                        $(row).addClass('bg-orange');
                    } else if (diff <= 1 && diff >= -2) {
                        $(row).addClass('bg-amber');
                    }
                },
                columns: [{
                        data: "no",
                        searchable: false,
                        orderable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: "nopd",
                        render: function(data, type, row, meta) {
                            return '<span class="font-bold font-13 text-info" title="Nomor Objek Pajak Daerah">[' +
                                data +
                                ']</span><br><span class="font-12" title="Nomor SKPD Terakhir">' +
                                row['nomorpenetapan'] + '</span>';
                        }
                    },
                    {
                        data: "luas"
                    },
                    {
                        data: "alamat_pasang",
                        render: function(data, type, row, meta) {
                            return '<span class="font-bold font-13 text-info" title="Pemilik Objek Pajak">[' +
                                row['pemilik'] +
                                ']</span><br><span class="font-12" title="Alamat Pemasangan">' +
                                data + '</span>';
                        }
                    },
                    {
                        data: "teks"
                    },
                    {
                        data: "pasang_akhir",
                        render: function(data, type, row, meta) {
                            // console.log(moment().diff(moment(data), 'months', true));
                            return '<span class="font-bold font-13">' + moment(data).format('ll') +
                                '</span><br><span class="label bg-light-blue">' + moment(data)
                                .fromNow() + '</span>';
                        }
                    },
                    {
                        data: "nopd",
                        searchable: false,
                        orderable: false,
                        render: function(data, type, row, meta) {
                            var asset_url = "{{ asset('images/loads.gif') }}";
                            var encoded_nopd =
                                "{{ url('wp/reklame/perpanjangan/' . base64_encode('"+data+"_nopd') . '/26') }}";
                            // $object->nopd.'_nopd'
                            return '<a href="javascript:void(0);" title="detail" onclick="detail_object(`' +
                            data + '`);" id="waitingState-' + data +
                                '"><i class="glyphicon glyphicon-th-list"></i></a><img src="' +
                                asset_url +
                                '" alt="Loading" style="display:none;" id="loadingState-' + data +
                                '">' + (moment().diff(moment(row['pasang_akhir']), 'days', true) >
                                    0 ? '<a class="p-l-5" href="' + encoded_nopd +
                                    '" title="Buat Perpanjangan" ><i class="glyphicon glyphicon-open-file"></i></a>' :
                                    '');
                        }
                    }
                ]
            });
        });

        $('.btn-export-excel').click(function() {
            // console.log($('#reklame-table_filter input').val());
            // $.ajax({
            //     type: "POST",
            //     xhrFields: {
            //             responseType: 'blob',
            //     },
            //     responseType: 'blob',
            //     headers: {
            //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //     },
            //     data: {
            //         _token: '{{ csrf_token() }}',
            //         filter: $('#filter-objek-pajak').serializeArray().reduce(function(json, {
            //             name,
            //             value
            //         }) {
            //             json[name] = value;
            //             return json;
            //         }, {}),
            //         search: $('#reklame-table_filter input').val()
            //     },
            //     url: "{{ url('wp/reklame/export/objek') }}",
            //     success: function(result, status, xhr) {
            //         console.log(result);
            //         var disposition = xhr.getResponseHeader('content-disposition');
            //         var matches = /"([^"]*)"/.exec(disposition);
            //         var filename = (matches != null && matches[1] ? matches[1] : 'Rekapitulasi Objek Pajak.xlsx');

            //         // The actual download
            //         var blob = new Blob([result], {
            //             type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            //         });
            //         var link = document.createElement('a');
            //         link.href = window.URL.createObjectURL(blob);
            //         link.download = filename;

            //         document.body.appendChild(link);

            //         link.click();
            //         document.body.removeChild(link);
            //     },
            //     error: function(data) {
            //         console.log('get error');
            //     }
            // });
            // $.ajax({

            //     type: 'POST',
            //     url: "{{ url('wp/reklame/export/objek') }}",
            //     data: {
            //         _token: '{{ csrf_token() }}',
            //         filter: $('#filter-objek-pajak').serializeArray().reduce(function(json, {
            //             name,
            //             value
            //         }) {
            //             json[name] = value;
            //             return json;
            //         }, {}),
            //         search: $('#reklame-table_filter input').val()
            //     },
            //     responseType: 'blob',
            //     headers: {
            //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //     },
            //     beforeSend: function() {
            //         // block_page('Data sedang di proses . . ');
            //     },
            //     success: function(result, status, xhr) {
            //         var disposition = xhr.getResponseHeader('content-disposition');

            //         var matches = /"([^"]*)"/.exec(disposition);

            //         var filename = (matches != null && matches[1] ? matches[1] : 'salary.xlsx');
            //         var blob = new Blob([result], {
            //             type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            //         });
            //         var link = document.createElement('a');
            //             link.href = window.URL.createObjectURL(blob);
            //             link.download = filename;

            //         document.body.appendChild(link);
            //         link.click();
            //         document.body.removeChild(link);
            //     },
            //     error: function(xhr) {
            //         // notif('warning', 'Peringatan', xhr.responseJSON.response.message);
            //     },
            //     complete: function() {
            //         // $.unblockUI();
            //     }
            // });
            var query = {
                filter: $('#filter-objek-pajak').serializeArray().reduce(function(json, {
                        name,
                        value
                    }) {
                        json[name] = value;
                        return json;
                    }, {}),
                search: $('#reklame-table_filter input').val()
            }


            var url = "{{ url('wp/reklame/export/objek') }}?" + $.param(query)

            window.location = url;

        });

        function update_dtpembayaran() {
            nopd = $('#nopd').val();
            table.ajax.url("{{ url('wp/reklame/get_dtpembayaran/') }}/" + nopd).load();
        }

        function update_dtpelayanan() {
            pelayananid = $('#pelayananid').val();
            pelayanantable.ajax.url("{{ url('wp/reklame/get_dtpelayanan/') }}/" + pelayananid).load();
        }

        function detail_object(nopd) {
            // console.log(moment());
            $('#waitingState-' + nopd).hide();
            $('#loadingState-' + nopd).show();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    nopd: nopd,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{ url('wp/reklame/detail') }}",
                success: function(data) {
                    console.log(data[1]);
                    $('#teks').html(data[0].teks);
                    $('#alamat_pasang').html(data[0].alamat_pasang);
                    $('#luas').html(data[0].luas);
                    $('#namajenis').html(data[0].jenis);
                    $('#unit_kewenangan').html(data[0].unit_kewenangan);
                    $('#desc_streklame').html(data[0].desc_streklame);
                    $('#unitkerja').html(data[0].kantor.unitkerja);
                    $('#histori-table').DataTable().clear();
                    $('#histori-table').DataTable().destroy();
                    var table = $('#histori-table').DataTable({
                        // retrieve: true,
                        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
                        "language": {
                            "lengthMenu": "Menampilkan _MENU_ Per Halaman",
                            "zeroRecords": "Tidak ada data",
                            "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                            "infoEmpty": "Tidak ada data",
                            "search": "Pencarian:",
                            "paginate": {
                                "previous": "Halaman Sebelumnya",
                                "next": "Halaman Selanjutnya",
                            },
                        },
                        data: data[1],
                        columns: [{
                                data: "kodedaftar"
                            },
                            {
                                data: "nomorpenetapan"
                            },
                            {
                                data: "tglterbit",
                                render: function(data, type, row, meta) {
                                    return moment(data).format('DD MMM YYYY')
                                }
                            },
                            {
                                data: "teks"
                            },
                            {
                                data: "pasang_awal",
                                render: function(data, type, row, meta) {
                                    return moment(data).format('DD MMM YYYY')
                                }
                            },
                            {
                                data: "pasang_akhir",
                                render: function(data, type, row, meta) {
                                    return moment(data).format('DD MMM YYYY')
                                }
                            },
                            {
                                data: "luas"
                            },
                            {
                                data: "muka"
                            },
                        ]
                    });
                    $('#reklame-detail').modal('show');
                    $('#waitingState-' + nopd).show();
                    $('#loadingState-' + nopd).hide();
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }

        function detailPelayanan(nomorpenetapan) {
            $('#waitingPelayananState-' + nomorpenetapan).hide();
            $('#loadingPelayananState-' + nomorpenetapan).show();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    nomorpenetapan: nomorpenetapan,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{ url('wp/reklame/detailpelayanan') }}",
                success: function(data) {
                    console.log(data)
                    $('#pelayanan_teks').html(data.teks);
                    $('#pelayanan_alamat_pasang').html(data.alamat_pasang);
                    $('#pelayanan_luas').html(data.luas);
                    $('#pelayanan_pasang_awal').html(data.pasang_awal);
                    $('#pelayanan_pasang_akhir').html(data.pasang_akhir);
                    $('#pelayanan_luas').html(data.luas);
                    $('#pelayanan_muka').html(data.muka);
                    $('#pelayanan_unitkerja').html(data.kantor.unitkerja);
                    $('#reklame-pelayanan-detail').modal('show');
                    $('#waitingPelayananState-' + nomorpenetapan).show();
                    $('#loadingPelayananState-' + nomorpenetapan).hide();
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }

        function showButton() {
            let pelayananid = $("#pelayananid").val();
            // console.log(pelayananid);
            if (pelayananid == 26) {
                $("#pelayananbuttonperpanjanganreklame").show();
                $("#pelayananobjekbarureklame").hide();
                $("#pelayananbuttonpembetulanreklame").hide();
                $('#pelayananbuttonbirobaru').hide();
                $('#pelayananbuttonbiroperpanjang').hide();
                $('#simulasiperhitunganpajakreklame').hide();
            } else if (pelayananid == 25) {
                $("#pelayananobjekbarureklame").show();
                $("#pelayananbuttonperpanjanganreklame").hide();
                $("#pelayananbuttonpembetulanreklame").hide();
                $('#pelayananbuttonbirobaru').hide();
                $('#pelayananbuttonbiroperpanjang').hide();
                $('#simulasiperhitunganpajakreklame').hide();
            } else if (pelayananid == 27) {
                $("#pelayananobjekbarureklame").hide();
                $("#pelayananbuttonperpanjanganreklame").hide();
                $("#pelayananbuttonpembetulanreklame").show();
                $('#pelayananbuttonbirobaru').hide();
                $('#pelayananbuttonbiroperpanjang').hide();
                $('#simulasiperhitunganpajakreklame').hide();
            } else if (pelayananid == 32) {
                $("#pelayananobjekbarureklame").hide();
                $("#pelayananbuttonperpanjanganreklame").hide();
                $("#pelayananbuttonpembetulanreklame").hide();
                $('#pelayananbuttonbirobaru').show();
                $('#pelayananbuttonbiroperpanjang').hide();
                $('#simulasiperhitunganpajakreklame').hide();
            }else if (pelayananid == 33) {
                $("#pelayananobjekbarureklame").hide();
                $("#pelayananbuttonperpanjanganreklame").hide();
                $("#pelayananbuttonpembetulanreklame").hide();
                $('#pelayananbuttonbirobaru').hide();
                $('#pelayananbuttonbiroperpanjang').show();
                $('#simulasiperhitunganpajakreklame').hide();
            }
            else if (pelayananid == 34) {
                $("#pelayananobjekbarureklame").hide();
                $("#pelayananbuttonperpanjanganreklame").hide();
                $("#pelayananbuttonpembetulanreklame").hide();
                $('#pelayananbuttonbirobaru').hide();
                $('#pelayananbuttonbiroperpanjang').hide();
                $('#simulasiperhitunganpajakreklame').show();
                
            }


            if (['25','26','27'].indexOf(pelayananid) >= 0) {
                pelayanantable.destroy();
                $('#pelayanan-table').empty();
                // pelayanantable.fnDestroy();
                pelayanantable = $('#pelayanan-table').DataTable({
                    dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
                    responsive: true,
                    serverSide: true,
                    // destroy:true,
                    colReorder: true,
                    processing: true,
                    "language": {
                        "lengthMenu": "Menampilkan _MENU_ Per Halaman",
                        "zeroRecords": "Tidak ada data",
                        "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                        "infoEmpty": "Tidak ada data",
                        "search": "Pencarian:",
                        "paginate": {
                            "previous": "Halaman Sebelumnya",
                            "next": "Halaman Selanjutnya",
                        },
                            "processing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>'
                    },
                    ajax: {
                        url: "{{ url('wp/reklame/get_dtpelayanan/') }}/" + pelayananid,
                        dataType: "json",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}"
                        }
                    },
                    columns: [{
                            data: "no",
                            searchable: false,
                            orderable: false,
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            },
                            title:'No'
                        },
                        {
                            data: "no_ketetapan_lama",
                            render: function(data, type, row, meta) {
                                return (data == null || data == 0) ? '-' : data;
                            },
                            title:'No Ketetapan Lama'
                        },
                        {
                            data: "no_ketetapan_baru",
                            render: function(data, type, row, meta) {
                                return (data == null || data == 0) ? '-' : data;
                            },
                            title:'No Ketetapan Baru'
                        },
                        {
                            data: "wajib_pajak",
                            title:'Wajib Pajak'
                        },
                        {
                            data: "lokasi",
                            render: function(data, type, row, meta) {
                                return (data == null || data == 0) ? '-' : data;
                            },
                            title:'Lokasi'
                        },
                        {
                            data: "teksreklame",
                            title:'Teks'
                        },
                        {
                            data: "keteranganreklame",
                            title:'Jenis'
                        },
                        {
                            data: "tglpasangbaru",
                            title:'Masa Pajak'
                        },
                        {
                            data: "tglkirimkode",
                            title:'Tgl Kirim'
                        },
                        {
                            data: "tgl_approval",
                            title:'Tgl Terima'
                        },
                        {
                            data: "status",
                            title:'Status'
                        },
                        {
                            data: "keterangan",
                            searchable: false,
                            orderable: false,
                            title:'Keterangan'
                        },
                        {
                            data: "survei",
                            searchable: false,
                            orderable: false,
                            title:'Survei Kepuasan Pelayanan'
                        }
                    ]
                });
            }
            else if (['34'].indexOf(pelayananid) >= 0) {
                pelayanantable.destroy();
                $('#pelayanan-table').empty();
                // pelayanantable.fnDestroy();
                pelayanantable = $('#pelayanan-table').DataTable({
                    dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
                    responsive: true,
                    serverSide: true,
                    // destroy:true,
                    colReorder: true,
                    processing: true,
                    "language": {
                        "lengthMenu": "Menampilkan _MENU_ Per Halaman",
                        "zeroRecords": "Tidak ada data",
                        "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                        "infoEmpty": "Tidak ada data",
                        "search": "Pencarian:",
                        "paginate": {
                            "previous": "Halaman Sebelumnya",
                            "next": "Halaman Selanjutnya",
                        },
                            "processing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>'
                    },
                    ajax: {
                        url: "{{ url('wp/reklame/get-simulasi/index') }}/" + pelayananid,
                        dataType: "json",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}"
                        }
                    },

                    columnDefs: [{ 
                        width: '70%', targets: 10}],
                    columns: [{
                            data: "no",
                            searchable: false,
                            orderable: false,
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            },
                            title:'No'
                        },
                        {
                            data: "code",
                            render: function(data, type, row, meta) {
                                return (data == null || data == 0) ? '-' : data;
                            },
                            title:'No. Simulasi'
                        },
                        {
                            data: "tgldaftar",
                            render: function(data, type, row, meta) {
                                var tgldaftar1 = data.split(' ');
                                var tgldaftar2 = tgldaftar1[0].split('-')
                                return tgldaftar2[2] + '-' + tgldaftar2[1]+ '-' + tgldaftar2[0];
                                //return ibnu[1];
                            },
                            title:'Tanggal Terbit'
                        },
                        {
                            data: "awalpasang",
                            render: function(data, type, row, meta) {
                                var awalpasang1 = data.split(' ');
                                var awalpasang2 = awalpasang1[0].split('-')
                                return awalpasang2[2] + '-' + awalpasang2[1]+ '-' + awalpasang2[0];
                            },
                            title:'Awal Pasang'
                        },
                        {
                            data: "akhirpasang",
                            render: function(data, type, row, meta) {
                                var akhirpasang = data.split(' ');
                                var akhirpasang = akhirpasang[0].split('-')
                                return akhirpasang[2] + '-' + akhirpasang[1]+ '-' + akhirpasang[0];
                            },
                            title:'Akhir Pasang'
                        },
                        // {
                        //     data: "tempatpasang",
                        //     title:'Tempat Pasang'
                        // },
                        {
                            data: "kabkotpemasangan",
                            title:'Kota'
                        },
                        {
                            data: "kecamatanpemasangan",
                            title:'Kecamatan'
                        },
                        {
                            data: "kelurahanpemasangan",
                            title:'Kelurahan'
                        },
                        {
                            data: "alamatpemasangan",
                            title:'Alamat Pemasangan'
                        },
                        {
                            data: "keterangan",
                            title:'Keterangan'
                        },
                        
                        {
                            data: "action",
                            title:'Action'
                        }
                        // ,
                        // {
                        //     title:'Action',
                        //     "render": function ( data, type, full, meta ) {
                        //         var ids = full.id;
                        //         return '<a href="reklame/generate/simulasi-pdf/'+ids+'" class="btn btn-sm"><i class="fa fa-print"><i></a>';
                                        
                        //     }
                        // },
                        // {
                        //     title:'Action',
                        //     "render": function ( data, type, full, meta ) {
                        //         var ids = full.id;
                        //         return '<button class="btn btn-sm" onclick="deleteSimulasiReklame('+ids+')"><i class="fa fa-print"><i></button>';
                        //     }
                        // }
                        // ,
                        // {
                        //     data: "pajakrokok",
                        //     searchable: false,
                        //     orderable: false,
                        //     title:'pajakrokok'
                        // }
                        // },
                        // {
                        //     data: "survei",
                        //     searchable: false,
                        //     orderable: false,
                        //     title:'Survei Kepuasan Pelayanan'
                        // }
                    ]
                });
            }else{
                pelayanantable.destroy();
                $('#pelayanan-table').empty();
                // pelayanantable.fnDestroy();
                pelayanantable = $('#pelayanan-table').DataTable({
                    dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
                    responsive: true,
                    serverSide: true,
                    // destroy:true,
                    colReorder: true,
                    processing: true,
                    "language": {
                        "lengthMenu": "Menampilkan _MENU_ Per Halaman",
                        "zeroRecords": "Tidak ada data",
                        "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                        "infoEmpty": "Tidak ada data",
                        "search": "Pencarian:",
                        "paginate": {
                            "previous": "Halaman Sebelumnya",
                            "next": "Halaman Selanjutnya",
                        },
                            "processing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>'
                    },
                    ajax: {
                        url: "{{ url('wp/reklame/get_dtpelayanan/') }}/" + pelayananid,
                        dataType: "json",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}"
                        }
                    },
                    columns: [{
                            data: "no",
                            searchable: false,
                            orderable: false,
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            },
                            title:'No'
                        },
                        {
                            data: "wajib_pajak",
                            title:'Pemohon'
                        },
                        {
                            data: "namabiro",
                            title:'Biro',
                            render: function(data, type, row, meta) {
                                return '<b>'+data + '</b><br><span class="text-light font-10">'+ (row['alamatbiro']) + '</span>';
                            },
                        },
                        {
                            data: "nib",
                            title:'NIB',
                            render: function(data, type, row, meta) {
                                return '<span class="font-12" title="Nomor Izin Berusaha">'+data + '</span><br><span class="text-light font-10" title="Jangka waktu TMT">'+(row['tmtawal'] != null ? moment(row['tmtawal']).format("YYYY-MM-DD") : '')+(row['tmtakhir'] != null ? '-'+moment(row['tmtakhir']).format("YYYY-MM-DD") : '') + '</span>';
                            },
                        },
                        {
                            data: "tglkirimkode",
                            title:'Tgl Kirim',
                            render: function(data, type, row, meta) {
                                return '<span class="font-10">'+data + '</span>';
                            },
                        },
                        {
                            data: "tgl_approval",
                            title:'Tgl Terima',
                            render: function(data, type, row, meta) {
                                return '<span class="font-10">'+data + '</span>';
                            },
                        },
                        {
                            data: "status",
                            title:'Status',
                            render: function(data, type, row, meta) {
                                return '<span class="font-12">'+data + '</span>';
                            },
                        },
                        {
                            data: "keterangan",
                            searchable: false,
                            orderable: false,
                            title:'Keterangan'
                        },
                        {
                            data: "survei",
                            searchable: false,
                            orderable: false,
                            title:'Survei Kepuasan Pelayanan'
                        }
                    ]
                });
            }

            if (pelayananid == "34") {
                // pelayanantable.ajax.url("{{url('wp/reklame/get-simulasi/index')}}").load();
                // pelayanantable.ajax.url("{{ url('wp/reklame/get-simulasi') }}/" + pelayananid).load();
            }
        }

        function approveBerkas(id, pelayanan) {
            swal({
                title: "Approve Berkas.",
                text: "Apakah anda sudah yakin dengan berkas nya?",
                showCancelButton: true,
                closeOnConfirm: false,
                buttons: true,
                showLoaderOnConfirm: true,
            }, function(inputValue) {
                if (inputValue === false) return false;
                $.ajax({
                        type: "POST",
                        dataType: 'json',
                        data: {
                            id: id,
                            pelayanan:pelayanan,
                            _token: '{{ csrf_token() }}',
                        },
                        url: "{{ url('wp/reklame/approveBerkas') }}"
                    })
                    .done(function(res) {
                        swal({
                            title: "Berhasil!",
                            text: res.text,
                            type: res.type,
                        }, function() {
                            window.location.replace("{{ url('wp/reklame') }}/");
                        })
                    })
                    .error(function(res) {
                        swal("Oops", "Gagal terkoneksi dengan server!", "error");
                    });
            });
        }

        function deleteSimulasiReklame(id) {
            swal({
                title: "Delete Berkas.",
                text: "Apakah anda yakin menghapus detail simulasinya?",
                showCancelButton: true,
                closeOnConfirm: false,
                buttons: true,
                type: "warning",
                showLoaderOnConfirm: true,
              
            }, function(inputValue) {
                if (inputValue === false) return false;
                $.ajax({
                        type: "POST",
                        dataType: 'json',
                        data: {
                            id: id,
                            _token: '{{ csrf_token() }}',
                        },
                        url: "{{ url('wp/reklame/delete-simulasi') }}"
                    })
                    .done(function(res) {
                        swal({
                            title: "Berhasil!",
                            text: res.text,
                            type: res.type,
                        }, function() {
                            window.location.replace("{{ url('wp/reklame') }}/");
                        })
                    })
                    .error(function(res) {
                        swal("Oops", "Gagal terkoneksi dengan server!", "error");
                    });
            });
            
        }

        function deleteBerkas(id, type) {
            swal({
                title: "Delete Berkas.",
                text: "Apakah anda yakin menghapus berkas nya?",
                showCancelButton: true,
                closeOnConfirm: false,
                buttons: true,
                type: "warning",
                showLoaderOnConfirm: true,
            }, function(inputValue) {
                if (inputValue === false) return false;
                $.ajax({
                        type: "POST",
                        dataType: 'json',
                        data: {
                            id: id,
                            type:type,
                            _token: '{{ csrf_token() }}',
                        },
                        url: "{{ url('wp/reklame/deleteBerkas') }}"
                    })
                    .done(function(res) {
                        swal({
                            title: "Berhasil!",
                            text: res.text,
                            type: res.type,
                        }, function() {
                            window.location.replace("{{ url('wp/reklame') }}/");
                        })
                    })
                    .error(function(res) {
                        swal("Oops", "Gagal terkoneksi dengan server!", "error");
                    });
            });
        }

        function tambah() {
            swal({
                title: $("#pelayananid").val() == 26 ? "Tambah Pelayanan Perpanjangan" : "Tambah Pelayanan Pembetulan",
                text: "Masukan Nomor Ketetapan: ",
                type: "input",
                showCancelButton: true,
                closeOnConfirm: false,
                showLoaderOnConfirm: true,
                animation: "slide-from-top",
                inputPlaceholder: "Nomor Ketetapan"
            }, function(inputValue) {
                if (inputValue === false) return false;
                if (inputValue === "") {
                    swal.showInputError("Nomor Ketetapan Tidak Boleh Kosong!");
                }
                $.ajax({
                        type: "POST",
                        dataType: 'json',
                        data: {
                            nomorpenetapan: inputValue,
                            pelayananid:$("#pelayananid").val(),
                            _token: '{{ csrf_token() }}',
                            encode: true
                        },
                        url: "{{ url('wp/reklame/validasi') }}"
                    })
                    .done(function(data) {
                        const pelayananid = $("#pelayananid").val();
                        if (data.valid === true) {
                            if (data.perpanjang === true) {
                                if (data.exist === false) {
                                    swal({
                                        title: "Berhasil!",
                                        text    : data.message,
                                        type: "success",
                                    }, function() {
                                        if (pelayananid == 26) {
                                            window.location.replace(
                                            "{{ url('wp/reklame/perpanjangan') }}/" + data
                                            .nomorketetapan + "/" + pelayananid);
                                        }else{
                                            window.location.replace(
                                            "{{ url('wp/reklame/pembetulan') }}/" + data
                                            .nomorketetapan + "/" + pelayananid);
                                        }
                                    })
                                } else {
                                    swal("Error!", data.message, "error");
                                }
                            } else {
                                swal("Error!", data.message, "error");
                            }
                        } else {
                            // swal("Error!", data.message, "error");
                            swal({
                                    title: "Error!",
                                    text: data.message,
                                    type: "error",
                                });
                        }
                    })
                    .error(function(data) {
                        swal("Oops", "Gagal terkoneksi dengan server!", "error");
                    });
            });
        }

        function perpanjanganBiro() {
            swal({
                title: "Tambah Pelayanan Perpanjangan Biro Periklanan",
                text: "Masukan Nomor Biro Terdaftar: ",
                type: "input",
                showCancelButton: true,
                closeOnConfirm: false,
                showLoaderOnConfirm: true,
                animation: "slide-from-top",
                inputPlaceholder: "Nomor Biro Terdaftar"
            }, function(inputValue) {
                if (inputValue === false) return false;
                if (inputValue === "") {
                    swal.showInputError("Nomor Biro Terdaftar Tidak Boleh Kosong!");
                }
                $.ajax({
                        type: "POST",
                        dataType: 'json',
                        data: {
                            bironomor: inputValue,
                            pelayananid:$("#pelayananid").val(),
                            _token: '{{ csrf_token() }}',
                            encode: true
                        },
                        url: "{{ url('wp/reklame/biro/validasi') }}"
                    })
                    .done(function(data) {
                        const pelayananid = $("#pelayananid").val();
                        if (data.valid === true) {
                            swal({
                                title: "Berhasil!",
                                text    : data.message,
                                type: "success",
                            }, function() {
                                    window.location.replace(
                                    "{{ url('wp/reklame/biro/perpanjangan') }}/" + data
                                    .nomorbiro);
                            });
                        } else {
                            // swal("Error!", data.message, "error");
                            swal({
                                    title: "Gagal!",
                                    text: data.message,
                                    type: "error",
                                });
                        }
                    })
                    .error(function(data) {
                        swal("Oops", "Gagal terkoneksi dengan server!", "error");
                    });
            });
        }


        function kirimUlangKode(id) {
            $('#loader' + id).show();
            $('#action' + id).hide();
            $.ajax({
                    url: '{{ url('wp/reklame/kirimUlangKode') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id
                    },
                    dataType: 'json',
                })
                .done(function(data) {
                    swal("Data Berhasil Dikirim!", "", "success");
                    $('#loader' + id).hide();
                    $('#action' + id).show();
                })
                .fail(function(data) {
                    console.log(data);
                    $('#loader' + id).hide();
                    $('#action' + id).show();
                });
        }

        var inputKode = function(id) {
            swal({
                title: "Input Kode Verifikasi!",
                text: "Dengan ini saya setuju dengan ketentuan dan persyaratan yang berlaku!",
                type: "input",
                showCancelButton: true,
                closeOnConfirm: false,
                confirmButtonText: "Saya Setuju!",
                showLoaderOnConfirm: true,
                inputPlaceholder: "Kode Verifikasi"
            }, function(inputValue) {
                if (inputValue === false) return false;
                if (inputValue === "") {
                    swal.showInputError("Kode Verifikasi harus diisi!");
                    return false
                }
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        kodeverifikasi: inputValue
                    },
                    url: '{{ url('wp/reklame/inputKode') }}',
                    success: function(data) {
                        if (data.status == 'success') {
                            swal("Berhasil!", data.message, "success");
                            update_dtpelayanan();
                        } else {
                            swal("Whoops!", data.message, "error");
                        }
                    },
                    error: function(data) {
                        console.log(data);
                    }
                });
            });
        }

        function master_message(id) {
            // $('#pelaporan-info').modal('show');
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                url: "{{ url('wp/reklame/pelayanan/message') }}",
                success: function(data) {
                    console.log(data)
                    $('#pesan_verifikasi').html(data.keterangan);
                    $('#tgl_verifikasi').html(data.tgl);
                    $('#nip_approve').html(data.petugas);
                    // $('#loader-detail-info').hide();
                    $('#message-info').modal('show');
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }
    </script>
@endpush
