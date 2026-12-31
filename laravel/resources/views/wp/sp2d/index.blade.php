@php
use App\Helpers\MyHelper;
@endphp

@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">{{$title}}</h1>
    </div>
</div>
@endsection
@push('style')
<link rel="stylesheet" href="{{ asset('template/multi') }}/css/owl.carousel.css">
    <style media="screen">
        th {
            vertical-align: top;
        }

        th, td {
            padding-top: 4px;
        }
        .owl-prev {
            width: 15px;
            height: 100px;
            position: absolute;
            top: 40%;
            margin-left: -25px;
            display: block !important;
            border:0px solid black;
        }

        .owl-next {
            width: 15px;
            height: 100px;
            position: absolute;
            top: 40%;
            right: -25px;
            display: block !important;
            border:0px solid black;
        }
        .owl-prev i, .owl-next i {color: #0eb3f0;}
        #form_edit_nik {
            overflow-y: auto;
        }
        #form_edit_npwp {
            overflow-y: auto;
        }
    </style>
@endpush

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <ul class="nav nav-tabs tab-nav-right col-blue" role="tablist">
                    <li class="active"><a href="#objekpajak" data-toggle="tab" class="col-blue"><i class="far fa-list-alt"></i>&nbsp;&nbsp;Objek Pajak</a></li>
                    <li><a href="#pembayaran" data-toggle="tab" class="col-blue" onclick="loadData('update_dtpembayaran');"><i class="fas fa-hand-holding-usd"></i>&nbsp;&nbsp;Pembayaran</a></li>
                    <li><a href="#pelaporan" data-toggle="tab" class="col-blue" onclick="loadData('updateDataTablePelaporan');"><i class="fas fa-file-alt"></i>&nbsp;&nbsp;Pelaporan</a></li>
                    {{-- <li><a href="#pelayanan" data-toggle="tab" class="col-blue"><i class="far fa-comments"></i>&nbsp;&nbsp;Pelayanan</a></li> --}}
                    @if(count($objects) && (request()->segment(2) == 'hotel' || request()->segment(2) == 'restoran'))
                        <li><a href="#info" data-toggle="tab" class="col-blue"><i class="fas fa-info-circle"></i>&nbsp;&nbsp;Info</a></li>
                    @endif
                    <li><a href=<?= url("/wp/{$slug}/index_sp2d/") ?> class="col-blue"><i class="far fa-comments"></i>&nbsp;&nbsp;Pelayanan</a></li>
                </ul>
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in active" id="objekpajak">
                        <div class="row clearfix">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover dataTable" id="global-table">
                                    <thead>
                                        <tr>
                                            <th width="20">No</th>
                                            <th>Nomor Objek Pajak</th>
                                            <th>Nomor Objek Pajak Baru</th>
                                            <th>NPWPD</th>
                                            <th>NPWPD Baru</th>
                                            <th>Nama Objek Pajak</th>
                                            <th>Alamat Objek Pajak</th>
                                            <th width="80">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(count($objects))
                                            @foreach($objects as $object)
                                            @php
                                                $nopHasQoute = '\''.$object->nop.'\'';
                                            @endphp
                                            <tr>
                                                <td></td>
                                                <td>{{ MyHelper::formatNopSp2dLama($object->nop) }}</td>
                                                <td>{{ MyHelper::formatNopSp2dLama($object->nopd_new) }}</td>
                                                <td>{{ $object->npwp_old}}</td>
                                                <td>{{ $object->npwp}}</td>
                                                <td>{{$object->nama_op}}</td>
                                                <td>{{$object->alamat_op}}</td>
                                                <td class="text-center">
                                                    <a href="javascript:void(0);" title="detail" onclick="detail_object('{{ $object->nop }}');" id="waitingStateSp2d-{{ str_replace('.', '', $object->nop) }}"><i class="glyphicon glyphicon-th-list"></i></a>
                                                    <img src="{{asset('images/loads.gif')}}" alt="Loading" style="display:none;" id="loadingStateSp2d-{{  str_replace('.', '',$object->nop) }}">
                                                </td>
                                            </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade in" id="pembayaran">
                        <div class="row clearfix">
                            @if ((!empty($param) && (auth()->user()->nik_npwp_nokehakiman == $param->param_value)) && (!in_array($slug, ['pbbkb', 'penerangan'])))
                                <div class="div-btn-setoran-bulking">
                                    <a href="{{ url("wp/{$slug}/pembayaran/batch") }}" class="btn btn-primary waves-effect pull-right btn-setoran-bulking"> Setoran Bulking </a>
                                </div>
                            @endif

                            <div id="pembayaran_setoran" class="col-md-12" {!! ((!empty($param) && (auth()->user()->nik_npwp_nokehakiman == $param->param_value)) && (!in_array($slug, ['pbbkb', 'penerangan']))) ? 'style="display:none;"' : '' !!}></div>
                        </div>
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <label class="form-label" for="user-group">Nama Objek Pajak</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select class="form-control show-tick" data-live-search="true" id="nop" onchange="update_dtpembayaran();">
                                            @if(count($objects))
                                            @if ((!empty($param) && (auth()->user()->nik_npwp_nokehakiman == $param->param_value)) && (!in_array($slug, ['pbbkb', 'penerangan'])))                                            <option value="all">-- SEMUA --</option>
                                            @endif
                                            @foreach($objects as $object)
                                            <option value="{{$object->nop}}">[{{ MyHelper::formatNopSp2dLama($object->nop) }}] {{$object->nama_op}}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            @if ((!empty($param) && (auth()->user()->nik_npwp_nokehakiman == $param->param_value)) && (!in_array($slug, ['pbbkb', 'penerangan'])))
                                <div class="col-md-4">
                                    <label class="form-label" for="user-group">Status Pembayaran</label>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <select class="form-control show-tick" data-live-search="true" id="stat" onchange="update_dtpembayaran()">
                                                <option value="all">-- SEMUA --</option>
                                                @foreach($stat as $s)
                                                <option value="{{$s}}">{{$s}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-12">
                                <div class="row clearfix">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover dataTable" id="pembayaran-data-table" width="100%">
                                            <thead>
                                                <tr>
                                                    <th width="20">No</th>
                                                    <th>Objek Pajak </th>
                                                    <th>No Ketetapan </th>
                                                    <th>Jenis</th>
                                                    <th>Masa Pajak</th>
                                                    <th>Tahun Pajak</th>
                                                    <th>Jatuh Tempo</th>
                                                    <th>Jumlah</th>
                                                    <th>Status Pembayaran</th>
                                                    <th width="80">Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade in" id="pelaporan">
                        {{-- <span id="container-button-add-detail-pelaporan"></span> --}}
                        <div class="row clearfix">
                            <span id="container-button-add-detail-pelaporan"></span>
                        </div>
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <label class="form-label" for="user-group">Nama Objek Pajak</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select class="form-control show-tick" data-live-search="true" id="detail-objek-pelaporan-nop" onchange="updateDataTablePelaporan();">
                                            @if(count($objects))
                                            @if ((!empty($param) && (auth()->user()->nik_npwp_nokehakiman == $param->param_value)) && (!in_array($slug, ['pbbkb', 'penerangan'])))                                            <option value="all">-- SEMUA --</option>
                                            @endif
                                            @foreach($objects as $object)
                                            <option value="{{$object->nop}}">[{{ MyHelper::formatNopSp2dLama($object->nop) }}] {{$object->nama_op}}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            @if ((!empty($param) && (auth()->user()->nik_npwp_nokehakiman == $param->param_value)) && (!in_array($slug, ['pbbkb', 'penerangan'])))
                                <div class="col-md-4">
                                    <label class="form-label" for="user-group">Status Pelaporan</label>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <select class="form-control show-tick" data-live-search="true" id="stat_sptpd" onchange="updateDataTablePelaporan()">
                                                <option value="all">-- SEMUA --</option>
                                                @foreach($stat_sptpd as $s)
                                                <option value="{{$s->id}}">{{$s->keterangan}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover dataTable" id="pelaporan-data-table" width="100%">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Tanggal Input</th>
                                                <th>Nomor Objek Pajak</th>
                                                <th>Masa Pajak</th>
                                                <th>Tahun Pajak</th>
                                                <th>Status</th>
                                                <th width="100">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade in" id="pelayanan">

                    </div>
                    <div role="tabpanel" class="tab-pane fade in" id="info">
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <h3 class="block" style="margin: 0 0 20px 15px;">Info Pejabat</h3>
                                    <table class="table table-bordered table-striped table-hover" id="info-data-table">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode Negara</th>
                                                <th>No ID Card</th>
                                                <th>Nama PNA</th>
                                                <th>Jabatan PNA</th>
                                                <th>Link PDF</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        @if(count($pna_list_penerima))
                                            @foreach($pna_list_penerima as $val)
                                            <tr>
                                                <td>{{$val->rownum}}</td>
                                                <td>{{$val->namanegara}}</td>
                                                <td>{{$val->noidcard}}</td>
                                                <td>{{$val->namapna}}</td>
                                                <td>{{ $val->jabatanpna }}</td>
                                                {{-- <td><a href="{{ url('/images/WP/data-pna/'.$val->urlpdf) }}" target="_blank">{{$val->urlpdf}}</a></td> --}}

                                                <td><a href="{{ url('dokumen/pna/download/'.$val->urlpdf) }}" target="_blank">{{$val->urlpdf}}</a></td>
                                                <td><a href="javascript:void(0);" title="detail" onclick="btn_modal_pna_list_penerima('{{ $val->idlist }}');" id="waitingStateSp2d-{{ str_replace('.', '', $val->idlist) }}"><i class="glyphicon glyphicon-th-list"></i></a></td>
                                            </tr>
                                            @endforeach
                                        @endif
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
<!-- CEK NTPD -->
<div class="modal fade" id="cek-ntpd-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-small" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4>CEK NTPD</h4>
            </div>
            <div class="modal-body">
                <div class="form-line">
                    <input type="text" class="form-control" id="cek-ntpd-value">
                    <input type="hidden" id="cek-ntpd-kodebayar-value">
                    <input type="hidden" id="masapajak-value">
                    <input type="hidden" id="tahunpajak-value">
                    <input type="hidden" id="nop-value">
                    <input type="hidden" id="jumlah-value">
                    <input type="hidden" id="jenissetoran-value">
                    <input type="hidden" id="sspdid-value">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="saveCekNtpdValue()" class="btn bg-blue col-white btn-link waves-effect">CEK</button>
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>



<div class="modal fade" id="form_petunjuk" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body text-center">
                <div class="owl-carousel">
                    <div class="item">
                        <img src="{{ asset('images/InformasiPembayaranSetoranMasa.png') }}" class="img-fluid" style="max-width: 100%; height: auto;">
                    </div>
                    <div class="item">
                        <img src="{{ asset('images/SPTPD_SanksiAdministrasi_.png') }}" class="img-fluid" style="max-width: 100%; height: auto;">
                    </div>
                    <div class="item">
                        <img src="{{ asset('images/PERUBAHAN_OBJEK_PAJAK_BERBASIS_KONSUMSI.png') }}" class="img-fluid" style="max-width: 100%; height: auto;">
                    </div>
                </div>
            </div>
            <div class="modal-footer text-center">
                <button type="button" class="btn bg-blue col-white btn-link waves-effect" data-dismiss="modal">
                    Ya, Saya Mengerti
                </button>
            </div>
        </div>
    </div>
</div>

<!-- DETAIL OBJECT -->
<div class="modal fade" id="global-detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL OBJEK PAJAK DAERAH - {{ $title }} </h4>
            </div>
            <div class="modal-body">
                <div id="loader-detail-object" class="text-center">
                    <img src="{{asset('images/loader.gif')}}"><br>
                </div>
                <div id="data-detail-object">
                    <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                    <h4 class="text-center">JALAN ABDUL MUIS NO.66 TELP. 3865580-85 Fax. 3865788 Jakarta 10160</h4>
                    <hr>
                    <p>
                        <h4>I. Data Wajib Pajak </h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th width="140">Nama Wajib Pajak</th>
                                <td>{{ $user->nama }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $user->alamat }}</td>
                            </tr>
                            <tr>
                                <th>Kodya/Kabupaten</th>
                                <td> {{ $user->kabkot }}</td>
                            </tr>
                            <tr>
                                <th>Kecamatan</th>
                                <td>{{ $user->kecamatan }}</td>
                            </tr>
                            <tr>
                                <th>Kelurahan</th>
                                <td>{{ $user->kelurahan }}</td>
                            </tr>
                            <tr>
                                <th>No. Telp/Fax</th>
                                <td>{{ $user->telp }}</td>
                            </tr>
                            <tr>
                                <th>NIK / NPWP</th>
                                <td>{{ $user->nik_npwp_nokehakiman }}</td>
                            </tr>
                        </table>
                        <h4>II. Data Objek Pajak </h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th>Nama Pemilik</th>
                                <td id="namawp"></td>
                            </tr>
                            <tr>
                                <th>Alamat Pemilik</th>
                                <td id="alamatwp"></td>
                            </tr>
                            <tr>
                                <th>Nama Objek Pajak</th>
                                <td id="namaop"></td>
                            </tr>
                            <tr>
                                <th>Alamat Objek Pajak</th>
                                <td id="alamatop"></td>
                            </tr>
                            <tr>
                                <th>NPWPD</th>
                                <td id="npwp"></td>
                            </tr>
                            <tr>
                                <th>Klasifikasi</th>
                                <td id="klasifikasi"></td>
                            </tr>
                            <tr>
                                <th>Kantor Tempat Pelayanan Verifikasi</th>
                                <td id="unit-kerja"></td>
                            </tr>
                        </table>
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>

<!-- DETAIL PELAPORAN MODAL -->
<div class="modal fade" id="detail-pelaporan-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL PELAPORAN PAJAK DAERAH - {{ $title }} </h4>
            </div>
            <div class="modal-body">
                <div id="loader-detail-pelaporan" class="text-center">
                    <img src="{{asset('images/loader.gif')}}"><br>
                </div>
                <div id="data-detail-pelaporan">
                    <h4 class="modal-title" style="text-align: center; font-size: 25px;">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>
                        BADAN PENDAPATAN DAERAH <br>
                        <span style="font-size: 19px; margin-top: 10px; display: inline-block;">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</span>
                    </h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover" id="append-select">
                        <tr>
                            <th>No. Pelayanan</th>
                            <td id="no-pelayanan"></td>
                        </tr>
                        <tr>
                            <th width="250">Tahun Pajak</th>
                            <td id="tahun-pajak"></td>
                        </tr>
                        <tr>
                            <th>Masa Pajak</th>
                            <td id="masa-pajak"></td>
                        </tr>
                        <tr>
                            <th>Tanggal Pelaporan</th>
                            <td id="tanggal-pelaporan"></td>
                        </tr>
                        <tr>
                            <th>Status Pelayanan</th>
                            <td id="status-pelayanan"></td>
                        </tr>
                    </table>
                    <hr>
                    <h4>I. Identitas Wajib Pajak :</h4>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="150">Nama Wajib Pajak</th>
                            <td id="nama-wajib-pajak"> </td>
                        </tr>
                        <tr>
                            <th width="150">Alamat Wajib Pajak</th>
                            <td id="alamat-wajib-pajak"> </td>
                        </tr>
                        <tr>
                            <th width="150">NPWPD</th>
                            <td id="npwpd"> </td>
                        </tr>
                        <tr>
                            <th width="150">NOPD</th>
                            <td id="nopd"> </td>
                        </tr>
                        <tr>
                            <th width="150">Nama Objek/Usaha</th>
                            <td id="nama-objek-usaha"> </td>
                        </tr>
                        <tr>
                            <th width="150">Alamat Objek Pajak</th>
                            <td id="alamat-objek-pajak"> </td>
                        </tr>
                    </table>

                    <h4>II. Diisi Oleh Pengusaha :</h4>

                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="200">
                                <h4>Klasifikasi Usaha</h4>
                            </th>
                            <td id="klasifikasi-usaha"> </td>
                        </tr>
                    </table>

                    <div id="checkFasilitas">
                        <h4>Fasilitas</h4>
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Nama Fasilitas</th>
                                    <th>Nilai</th>
                                    <th>Satuan</th>
                                </tr>
                            </thead>
                            <tbody id="fasilitas"></tbody>
                        </table>
                    </div>

                    <h4>Data Pembayaran</h4>
                    @if ($slug == 'penerangan')
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th width="500">Pembayaran Dari</th>
                                    <th width="200" style="text-align: center">Volume Penjualan(KWH)</th>
                                    <th width="500" style="text-align: center">Harga Jual</th>
                                    <th width="500" style="text-align: center">Tarif</th>
                                    <th width="500" style="text-align: center">Pajak Terutang</th>
                                </tr>
                            </thead>
                            <tbody id="data-pembayaran"></tbody>
                        </table>
                    @else
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th width="500">Pembayaran Dari</th>
                                    <th width="200">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody id="data-pembayaran"></tbody>
                        </table>
                    @endif

                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th>Dasar Pengenaan Pajak (DPP)</th>
                            <td id="dasar-pengenaan-pajak" style="text-align: right;"> </td>
                        </tr>
                        @if ($slug == "penerangan")
                        <tr>
                            <th>Total Pajak Terutang</th>
                            <td id="pajak-terutang" style="text-align: right;"> </td>
                        </tr>
                        @else
                        <tr>
                            <th>Total Pajak Terutang (<span id="tarif-pajak"></span>% X DPP)</th>
                            <td id="pajak-terutang" style="text-align: right;"> </td>
                        </tr>
                        @endif
                        <tr>
                            <th>Sanksi Administrasi</th>
                            <td id="sanksi-administrasi" style="text-align: right;"> </td>
                        </tr>
                        <tr>
                            <th>Jumlah Pajak Yang Telah Dibayar</th>
                            <td id="jumlah-pajak-yang-telah-dibayar" style="text-align: right;"> </td>
                        </tr>
                        <tr>
                            <th>Pajak Kurang Bayar</th>
                            <td width="200" id="pajak-kurang-bayar" style="text-align: right;"> </td>
                        </tr>
                        <tr>
                            <th>Pajak Lebih Bayar</th>
                            <td id="pajak-lebih-bayar" style="text-align: right;"> </td>
                        </tr>
                        <tr>
                            <th>Pajak Yang Harus Dibayar</th>
                            <td id="pajak-yang-harus-dibayar" style="text-align: right;"> </td>
                        </tr>
                    </table>
                    <div id="data-pendukung"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>

<!-- DETAIL INFO -->
<div class="modal fade" id="pelaporan-info" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL INFORMASI </h4>
            </div>
            <div class="modal-body">
                <div id="loader-detail-info" class="text-center">
                    <img src="{{asset('images/loader.gif')}}"><br>
                </div>
                <div id="data-detail-info">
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
</div>

<!-- DETAIL MODAL PNA LIST PENERIMA -->
<div class="modal fade" id="modal-detail-pna-list-penerima" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL PNA LIST PENERIMA</h4>
            </div>
            <div class="modal-body">
                <div id="loader-detail-pna-list-penerima" class="text-center">
                    <img src="{{asset('images/loader.gif')}}"><br>
                </div>
                <div id="data-detail-pna-list-penerima">
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th>No ID card</th>
                            <td id="id-list"></td>
                        </tr>
                        <tr>
                            <th>Nama Negara</th>
                            <td id="kd-negara"></td>
                        </tr>
                        <tr>
                            <th>Nama PNA</th>
                            <td id="nama-pna"></td>
                        </tr>
                        <tr>
                            <th>Jabatan PNA</th>
                            <td id="jabatan-pna"></td>
                        </tr>
                        {{-- <tr>
                            <th>Alamat PNA</th>
                            <td id="alamat-pna"></td>
                        </tr> --}}
                        {{-- <tr>
                            <th>Aktif</th>
                            <td id="is-valid"></td>
                        </tr> --}}
                        <tr>
                            <th>No SK</th>
                            <td id="no-sk"></td>
                        </tr>
                        <tr>
                            <th>Tanggal SK</th>
                            <td id="tgl-sk"></td>
                        </tr>
                        {{-- <tr>
                            <th>Berlaku Sampai</th>
                            <td id="berlaku-sampai"></td>
                        </tr> --}}
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- LOADER MODAL -->
<div class="modal fade" id="modal-loader" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{asset('images/loader.gif')}}"><br>
                Mohon Menunggu.. <br>
                Sedang Menyiapkan Data..
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-bulking-kodebayar" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="dialog">
        <form action="" action="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Bulking Kode Bayar</h4>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered table-striped table-hover" id="form-bulking-pembayaran">
                        <tr id="metode-pembayaran">
                            <th width="25%">Pilih Metode Pembayaran</th>
                            <td id="carabayar">
                                <div class="input-group">
                                    @foreach($carabayar as $cara)
                                        <input name="carabayar" type="radio" id="cara{{$cara->carabayarid}}" class="with-gap radio-col-blue" value="{{$cara->carabayarid}}" onchange="checkBank(`{{$cara->carabayarid}}`, `{{$cara->deskripsi}}`);">
                                        <label for="cara{{$cara->carabayarid}}">{{$cara->deskripsi}}</label>
                                    @endforeach
                                </div>
                            </td>
                        </tr>

                    </table>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn bg-blue col-white btn-link waves-effect">SUBMIT</button>
                    <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<link rel="stylesheet" href="{{ asset('template/multi') }}/css/owl.carousel.css">
@endpush

@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Jquery DataTable Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<script src="{{asset('template/multi')}}/js/owl.carousel.min.js"></script>
<script src="{{ asset('js/bulking-kodebayar.js') }}"></script>
<!-- Custom JS -->
<script type="text/javascript">
    $('#form_petunjuk').modal("show");

    const ob = {
        center: true,
        items:1,
        loop:true,
        autoPlay:true,
        autoPlayTimeout:100,
        autoPlayHoverPause:true,
        navigation : true,
        dots: true,
        navigationText : ['<i class="fa fa-angle-left fa-2x" aria-hidden="true"></i>','<i class="fa fa-angle-right fa-2x" aria-hidden="true"></i>'],
        responsiveClass:true,
        responsive:{
            0:{
                items:1,
                // nav:true
            },
            600:{
                items:1,
                // nav:false
            },
            1000:{
                items:1,
                // nav:true,
                // loop:false
            }
        }
    };

    $('.owl-carousel').owlCarousel(ob);
</script>
<script type="text/javascript">

    const slug = '{{$slug}}';
    const session_pln = '{{$session_pln}}';

    let firstLoad = {
        'update_dtpembayaran': true,
        'updateDataTablePelaporan': true
    };

    function loadData(functionName){
        if (functionName && firstLoad.hasOwnProperty(functionName) &&  firstLoad[functionName] == true){
            window[functionName]();
            firstLoad[functionName] = false;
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

        var global_table = $('#global-table').DataTable({
            dom: '"<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
            responsive: true,
            columnDefs: [{
                searchable: false,
                orderable: false,
                targets: 0
            }],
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
        });

        global_table.on('order.dt search.dt', function() {
            global_table.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        var info_data_table = $('#info-data-table').DataTable({
            dom: '"<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
            responsive: true,
            columnDefs: [{
                searchable: false,
                orderable: false,
                targets: 0
            }],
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
        });

        info_data_table.on('order.dt search.dt', function() {
            info_data_table.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        // update_dtpembayaran();
        // updateDataTablePelaporan();
    });

    $('#pembayaran-data-table').on('processing.dt', function ( e, settings, processing ) {
        if (processing) {
            $('#modal-loader').modal({backdrop: false});
        } else {
            $('#modal-loader').modal('hide');
        }
    });

    $('#pelaporan-data-table').on('processing.dt', function ( e, settings, processing ) {
        if (processing) {
            $('#modal-loader').modal({backdrop: false});
        } else {
            $('#modal-loader').modal('hide');
        }
    });

    var table = $('#pembayaran-data-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        serverSide: true,
        processing: true,
        responsive: true,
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
            url: "{{url('get_dtempty')}}",
            dataType: "json",
            type: "POST",
            data: {
                _token: "{{csrf_token()}}"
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
                data: "objekpajak"
            },
            {
                data: "sspdid"
            },
            {
                data: "jenissetoran"
            },
            {
                data: "masapajak"
            },
            {
                data: "tahunpajak"
            },
            {
                data: "jatuh_tempo"
            },
            {
                data: "jumlah",
                className: "text-right"
            },
            {
                data: "status"
            },
            {
                data: "keterangan",
                searchable: false,
                orderable: false
            }
        ]
    })

    function update_dtpembayaran() {
        var nop = $('#nop').val();
        console.log(nop);
        if (nop != 'all') {
            if ($(".div-btn-setoran-bulking")[0]){
                $(".div-btn-setoran-bulking").hide();
                $("#pembayaran_setoran").show();
            }
        }else{
            if ($(".div-btn-setoran-bulking")[0]){
                $(".div-btn-setoran-bulking").show();
                $("#pembayaran_setoran").hide();
            }
        }
        const stat = typeof $('#stat').val() == "undefined" ? "" : "|" + $('#stat').val();
        if (nop) {
            url = "{{url('/wp')}}/" + slug + "/input_setoran_masa/" + nop;
            $("#pembayaran_setoran").html('<a href="'+url+'" class="btn btn-primary waves-effect pull-right"> Input Setoran Pajak </a>');
        }
        table.ajax.url("{{url('wp/'.$slug.'/data-pembayaran')}}/"+ nop + stat).load();
    }

    var dataTablePelaporan = $('#pelaporan-data-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        serverSide: true,
        processing: true,
        responsive: true,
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
            url: "{{url('get_dtempty')}}",
            dataType: "json",
            type: "POST",
            data: {
                _token: "{{csrf_token()}}"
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
                data: "tglentri"
            },
            {
                data: "nopd"
            },
            {
                data: "masapajak"
            },
            {
                data: "tahunpajak"
            },
            {
                data: "status"
            },
            {
                data: "keterangan",
                searchable: false,
                orderable: false
            }
        ]
    });

    function updateDataTablePelaporan() {
        detailObjekPelaporanNop = $('#detail-objek-pelaporan-nop').val();
        const stat_sptpd = typeof $('#stat_sptpd').val() == "undefined" ? "" : "|" + $('#stat_sptpd').val();

        isbatch = "{{!empty($param) && (auth()->user()->nik_npwp_nokehakiman == $param->param_value)) && (!in_array($slug, ['pbbkb', 'penerangan'])}}";
        if (detailObjekPelaporanNop) {
            var urltambah = "{{url('/wp')}}/"+slug+"/add_detail_pelaporan/"+detailObjekPelaporanNop;
            var urltambahMass = "{{url('/wp')}}/"+slug+"/mass_insert/";

            const dis = detailObjekPelaporanNop == "all" ? "disabled" : "";
            const urltambahBatch = "{{url('/wp')}}/"+slug+"/add_pelaporan_batch/"+detailObjekPelaporanNop;
            const btn_batch = (isbatch == "1") ? '<a href="'+urltambahBatch+'" class="btn btn-info waves-effect" style="margin-right: 8px;"> Ubah SPTPD Draft </a>' : "";

            if (session_pln) {
                $("#container-button-add-detail-pelaporan").css("float", "right").html(
                    '<a href="'+urltambah+'" class="btn btn-info waves-effect" style="margin-right: 8px;"> Tambah </a>'
                );
            } else {
                $("#container-button-add-detail-pelaporan").css("float", "right").html(
                    '<a href="'+urltambah+'" class="btn btn-info waves-effect singlelap '+dis+'" '+dis+' style="margin-right: 8px;"> Tambah </a>' + btn_batch
                    // '<a href="'+urltambahMass+'" class="btn btn-info waves-effect">Tambah Massal</a>'
                );
            }
        }
        dataTablePelaporan.ajax.url("{{url('wp/'.$slug.'/get-data-table-pelaporan/')}}/" + detailObjekPelaporanNop + stat_sptpd).load();
    }

    $(document).on("click", ".singlelap", function() {
        if ($(this).hasClass('disabled')) {
            event.preventDefault();
            console.log('Anchor click prevented because it is disabled.');
        }
    })

    function triggerCekNtpdModal(kodebayar, nop, ntpd, jenissetoran, masapajak, tahunpajak, jumlah, sspdid) {
        $("#sspdid-value").val(sspdid);
        $("#tahunpajak-value").val(tahunpajak);
        $("#masapajak-value").val(masapajak);
        $("#jenissetoran-value").val(jenissetoran);
        $("#nop-value").val(nop);
        $("#jumlah-value").val(jumlah);
        $("#cek-ntpd-value").val(ntpd);
        $("#cek-ntpd-kodebayar-value").val(kodebayar);
        $('#cek-ntpd-modal').modal('show');
    }

    function saveCekNtpdValue() {
        var sspdidValue = $("#sspdid-value").val();
        var tahunpajakValue = $("#tahunpajak-value").val();
        var masapajakValue = $("#masapajak-value").val();
        var jenissetoranValue = $("#jenissetoran-value").val();
        var nopValue = $("#nop-value").val();
        var jumlahValue = $("#jumlah-value").val();
        var ntpdValue = $("#cek-ntpd-value").val();
        var kodebayarValue = $("#cek-ntpd-kodebayar-value").val();

        $.ajax({
                url: '{{url("/wp")}}/cekntpd',
                type: 'POST',
                dataType: 'JSON',
                data: {
                    sspdid: sspdidValue,
                    tahunpajak: tahunpajakValue,
                    masapajak: masapajakValue,
                    jenissetoran: jenissetoranValue,
                    kodebayar: kodebayarValue,
                    nop: nopValue,
                    jumlah: jumlahValue,
                    ntpdValue: ntpdValue,
                    _token: '{{ csrf_token() }}'
                }
            })
            .done(function(data) {
                if (data.status == "error") {
                    swal("Gagal!", data.message, "error");
                } else {
                    $('#cek-ntpd-modal').modal('hide');
                    swal("Berhasil!", data.message, "success");
                }
            })
            .fail(function(data) {
                console.log(data);
            })
    }

    function kirimBerkas(id) {
        swal({
            title: "Apakah Anda Yakin",
            text: "ingin mengirimkan permohonan beserta berkas ini?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, Kirim!",
            cancelButtonText: "Tidak!",
            showLoaderOnConfirm: true,
            closeOnConfirm: false
        }, function confirm() {
            if (!confirm) return;
            $.ajax({
                url: '{{url("/wp")}}/'+slug+'/'+'kirim_berkas_pelaporan'+'/'+id,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                },
                dataType: 'json',
            })
            .done(function(data) {
                swal("Data Berhasil Dikirim!", "", "success");
                updateDataTablePelaporan();
                console.log(data);
            })
            .fail(function(data) {
                console.log(data);
            });
        });
    }

    function kirimPelaporan(id) {
        swal({
            title: "Apakah Anda Yakin",
            text: "Kirim Data Pelaporan ini?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, Kirim!",
            cancelButtonText: "Tidak!",
            showLoaderOnConfirm: true,
            closeOnConfirm: false
        }, function confirm() {
            if (!confirm) return;
            $.ajax({
                url: '{{url("/wp")}}/'+slug+'/'+'kirim_data_pelaporan'+'/'+id,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                },
                dataType: 'json',
            })
            .done(function(data) {
                swal("Data Berhasil Dikirim!", data.message, "success");
                updateDataTablePelaporan();
                console.log(data);
            })
            .fail(function(data) {
                console.log(data);
            });
        });
    }

    function kirimUlangKode(id) {
        $('#loader'+id).show();
        $('#action'+id).hide();
        $.ajax({
            url: '{{url("/wp")}}/'+slug+'/'+'kirim_ulang_kode_pelaporan'+'/'+id,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
            },
            dataType: 'json',
        })
        .done(function(data) {
            swal("Data Berhasil Dikirim!", "", "success");
            $('#loader'+id).hide();
            $('#action'+id).show();
        })
        .fail(function(data) {
            console.log(data);
            $('#loader'+id).hide();
            $('#action'+id).show();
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
        }, function (inputValue) {
            if (inputValue === false) return false;
            if (inputValue === "") {
                swal.showInputError("Kode Verifikasi harus diisi!"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', kodeverifikasi: inputValue},
                url: '{{url("/wp")}}/'+slug+'/'+'input_kode_verifikasi_pelaporan'+'/'+id,
                success: function(data) {
                    if (data.status == 'success') {
                        swal("Berhasil!", data.message, "success");
                        updateDataTablePelaporan();
                    } else {
                        swal("Yaaaahh!", data.message, "error");
                    }
                },
                error: function(data) {
                    console.log(data);
                }
            });
        });
    }

    function hapusPelaporan(id) {
        swal({
            title: "Apakah Anda yakin ingin menghapus Pelaporan ini?",
            text: "",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Tidak!",
            showLoaderOnConfirm: true,
            closeOnConfirm: false
        }, function isDelete() {
            if (!isDelete) return;
            $.ajax({
                url: '{{url("/wp")}}/'+slug+'/'+'hapus_pelaporan'+'/'+id,
                type: 'DELETE',
                dataType: 'json',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(result) {
                    if (result.hasOwnProperty('status')){
                        swal(result.message, "", result.status ? "success" : "error");
                    } else {
                        swal("Laporan Berhasil Dihapus!", "", "success");
                    }
                    updateDataTablePelaporan();
                }
            });
        });
    }

    function detailPelaporan(id) {
        $('#loader-detail-pelaporan').show();
        $('#data-detail-pelaporan').hide();
        $('#detail-pelaporan-modal').modal('show');
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                _token: '{{ csrf_token() }}',
            },
            url: '{{url("/wp")}}/'+slug+'/'+'detail_pelaporan'+'/'+id,
            success: function(data) {
                // console.log(data.session, 'ini session');
                $("#tahun-pajak").html(data.msptpdsp2d.tahunpajak);
                $("#masa-pajak").html(bulan(data.msptpdsp2d.masapajak));
                $("#tanggal-pelaporan").html(data.msptpdsp2d.tglpelaporan);
                $("#nama-wajib-pajak").html(data.object.nama_wp);
                $("#alamat-wajib-pajak").html(data.object.alamat_wp);
                $("#npwpd").html(data.object.npwp);
                $("#nopd").html(data.object.nop);
                $("#nama-objek-usaha").html(data.object.nama_op);
                $("#alamat-objek-pajak").html(data.object.alamat_op);
                $("#klasifikasi-usaha").html(data.object.klasifikasi);
                if (data.msptpdsp2d.hasOwnProperty('no_pelayanan')){
                    $("#no-pelayanan, status-pelayanan").parents('tr').removeClass("hide");
                    $("#no-pelayanan").html(data.msptpdsp2d.no_pelayanan);
                    $("#status-pelayanan").html(data.msptpdsp2d.status_pelayanan);
                }else {
                    $("#no-pelayanan, #status-pelayanan").parents('tr').addClass("hide");
                }

                if (data.checkFasilitas.length == 0) {
                    $("#checkFasilitas").css('display', 'none');
                } else {
                    $("#checkFasilitas").css('display', 'block');
                    $("#fasilitas").html(data.trFasilitas)
                }

                $("#data-pembayaran").html(data.dataPembayarans);
                if(slug == 'penerangan'){
                    $("#pajak-terutang").html(data.pajakTerutangPPJ);
                }else{
                    $("#pajak-terutang").html(data.msptpdsp2d.pajakterutang);
                }


                $("#dasar-pengenaan-pajak").html(data.msptpdsp2d.dpp);
                $("#tarif-pajak").html(data.tarifPajak);

                $("#sanksi-administrasi").html(data.msptpdsp2d.sanksiadministrasi);
                $("#jumlah-pajak-yang-telah-dibayar").html(data.msptpdsp2d.pajaksudahbayar);
                $("#pajak-lebih-bayar").html(data.msptpdsp2d.pajaklebihbayar);
                $("#pajak-kurang-bayar").html(data.msptpdsp2d.pajakkurangbayar);
                $("#pajak-yang-harus-dibayar").html(data.msptpdsp2d.pajakkurangbayar);

                $("#data-pendukung").html(data.dataPendukungs);
                $('#loader-detail-pelaporan').hide();
                $('#data-detail-pelaporan').show();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function detail_pelaporan(nop) {
        window.location.href = '{{url("/wp")}}/' + slug + '/' + nop + '/pelaporan';
    }

    function clean_number(numb) {
        var x = parseInt(String(numb).replace(/\./gi, ''));
        if (x > 0) {
            return x;
        } else {
            return 0;
        }
    }

    function detail_object(nop) {
        $('#loader-detail-object').show();
        $('#data-detail-object').hide();
        $('#global-detail').modal('show');
        $.ajax({
            // type: "POST",
            dataType: 'json',
            data: {
                _token: '{{ csrf_token() }}',
                nop: nop
            },
            url: "{{url('wp/'.$slug.'/detail-object')}}",
            success: function(data) {
                $('#namawp').html(data.nama_wp);
                $('#alamatwp').html(data.alamat_wp);
                $('#npwpwp').html(data.npwp);
                $('#nikwp').html(data.alamat_wp);
                $('#propinsiwp').html(data.propinsiwp);
                $('#kotawp').html(data.kotawp);
                $('#kecamatanwp').html(data.kecamatanwp);
                $('#kelurahanwp').html(data.kelurahanwp);
                // B
                $('#namaop').html(data.nama_op);
                $('#alamatop').html(data.alamat_op);
                $('#npwp').html(data.npwp);
                $('#npwp-pelaporan').html(data.npwp);
                $('#klasifikasi').html(data.klasifikasi);
                $('#unit-kerja').html(data.namaunit);

                $('#loader-detail-object').hide();
                $('#data-detail-object').show();
            },
            error: function(data) {
                console.log(data)
            }
        });
    }

    function btn_modal_pna_list_penerima(idlist) {
        $('#loader-detail-pna-list-penerima').show();
        $('#data-detail-pna-list-penerima').hide();
        $('#modal-detail-pna-list-penerima').modal('show');
        $.ajax({
            url: '/wp/get-detail-pna-list-penerima',
            type: 'GET',
            data: {
                idlist : idlist
            }
        })
        .done(function(data) {
            console.log(data)
            $('#id-list').html(data.noidcard);
            // $('#id-list').html(data.idlist);
            $('#kd-negara').html(data.kdnegara);
            $('#nama-pna').html(data.namapna);
            $('#jabatan-pna').html(data.jabatanpna);
            // $('#alamat-pna').html(data.alamatpna);
            $('#url-pdf').html('<a href="/images/WP/data-pna/'+data.urlpdf+'" target="_blank">'+data.urlpdf+'</a>');
            // $('#is-valid').html(data.isvalid);
            $('#tgl-sk').html(data.tglsk);
            $('#no-sk').html(data.nosk);
            // $('#berlaku-sampai').html(data.berlakusampai);

            $('#loader-detail-pna-list-penerima').hide();
            $('#data-detail-pna-list-penerima').show();
        })
        .fail(function(data) {
            console.log(data);
        })
    }

    function fdate(date) {
        var months = [ "Januari", "Februari", "Maret", "April", "Mei", "Juni",
               "Juli", "Agustus", "September", "Oktober", "November", "Desember" ];

        var d = new Date(date),
            month = '' + (d.getMonth() + 1),
            day = '' + d.getDate(),
            year = d.getFullYear();

        if (month.length < 2) month = '0' + month;
        if (day.length < 2) day = '0' + day;

        var month_name = months[(d.getMonth())];

        return [day, month_name, year].join(' ');
    }

    function bulan(bulan) {
        switch (bulan) {
            case '1' || '01':
                return bulan = 'JANUARI';
                break;
            case '2' || '02':
                return bulan = 'FEBRUARI';
            case '3' || '03':
                return bulan = 'MARET';
            case '4' || '04':
                return bulan = 'APRIL';
            case '5' || '05':
                return bulan = 'MEI';
            case '6' || '06':
                return bulan = 'JUNI';
            case '7' || '07':
                return bulan = 'JULI';
            case '8' || '08':
                return bulan = 'AGUSTUS';
            case '9' || '09':
                return bulan = 'SEPTEMBER';
            case '10':
                return bulan = 'OKTOBER';
            case '11':
                return bulan = 'NOVEMBER';
            case '12':
                return bulan = 'DESEMBER';
            default:
        }
    }

    function detail_info(id) {
        $('#loader-detail-info').show();
        $('#data-detail-info').hide();
        $('#pelaporan-info').modal('show');
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: '{{url("/wp")}}/'+slug+'/'+'detail_message_pelaporan',
            success: function(data) {
                if (data !== null) {
                    $('#pesan_verifikasi').html(data.keterangan_tolak);
                    $('#tgl_verifikasi').html(data.tgl_tolak);
                    $('#nip_approve').html(data.nip_tolak);
                } else {
                    $('#pesan_verifikasi').html('');
                    $('#tgl_verifikasi').html('');
                    $('#nip_approve').html('');
                }
                $('#loader-detail-info').hide();
                $('#data-detail-info').show();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    const sendChat = function(id, jenis) {
        swal({
            title: "Anda akan kirim pesan terkait pelayanan ini",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Kirim!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Isi Pesan",
            animation: "slide-from-top",
            text: `<textarea id='pesanTextarea' style='width:100%;height:15vh' maxlength="100" placeholder='Isi pesan ...'></textarea>`,
            html: true,
        }, function (inputValue) {
            const pesanTextarea = $('#pesanTextarea').val();
            if (inputValue === false) return false;
            if (pesanTextarea === "") {
                swal.showInputError("Isi pesan harus diisi!"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', master_id: id, pesanTextarea, jenis},
                url: "{{ url('wp/messaging/thread') }}",
                success: function(data) {
                    swal({
                        // title: data.success ? "Berhasil!" : "Gagal",
                        title: data.message,
                        icon: data.success ? "success" : "error",
                        text: "Apakah anda mau melanjutkan ke halaman pesan?",
                        showCancelButton: true,
                    }, function(input) {
                        if (input) {
                            window.location.href = data.link;
                        }
                    })
                },
                error: function(data) {
                    console.log(data);
                }
            });
        });
    }

    function batalKodeBayar(kodebayar){
        swal({
            title: "Konfirmasi",
            icon:"question",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Batalkan!",
            showLoaderOnConfirm: true,
            // inputPlaceholder: "Isi Pesan",
            animation: "slide-from-top",
            text: "Anda yakin untuk membatalkan kodebayar "+kodebayar+" ?",
            // html: true,
        }, function (inputValue) {
            // const pesanTextarea = $('#pesanTextarea').val();
            console.log(inputValue);
            if (inputValue) {
                $.ajax({
                    url: '{{url("/wp")}}/'+slug+'/'+'pembayaran/kodebayar/batal',
                    type: "POST",
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                            "content"
                        ),
                    },
                    data: { kodebayar: kodebayar },
                    dataType: "JSON",
                    beforeSend: function () {
                        // block_page('Data sedang di proses . . ');
                    },
                    success: function (data) {
                        swal({
                            // title: data.success ? "Berhasil!" : "Gagal",
                            title: 'Informasi',
                            icon: data.status ? "success" : "error",
                            text: data.message,
                            showCancelButton: false,
                        }, function(input) {
                            window.location.reload();
                        })
                    },
                    error: function (data) {

                    },
                    complete: function () {
                        // $.unblockUI();
                    },
                });
            }
        });
    }

    function ubahDraftPelaporan(nop){
        const li = "{{url('/wp')}}/"+slug+"/add_pelaporan_batch/"+nop;
        window.location.href = li;
    }

</script>
@endpush
