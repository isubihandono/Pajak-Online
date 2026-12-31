@extends('layouts.homebsb')
@push('style')
<style>
    .modal .modal-footer {
        border-top:  1px solid #e5e5e5 !important;
    }
    #table-list-tagihan, #table-list-tagihan-detail, #table-list-tagihan-aktif, #table-list-tagihan-search{
        width: 100% !important;
    }
    .modal-body .input-group{
        margin-bottom:0px;
    }
    .modal-body .row{
        margin-bottom:10px;
    }
    #modal-list-tagihan{
        overflow-y:auto;
    }
    p.text-tagihan{
        margin-left:20px;
        font-weight: bold;
    }
    .card .body .col-xs-8, .card .body .col-sm-8, .card .body .col-md-8, .card .body .col-lg-8{
        margin-bottom: 10px !important;
    }

    [type="checkbox"].filled-in:not(:checked) + label:after{
        border-radius:5px;
        border: 1px solid #999 !important;
    }

    .thumbnail{
        border-radius: 5px !important;
    }

    .thumbnail.active{
        border: 1.5px solid #337ab7 !important;
    }
    .thumbnail img{
        padding:20px;
    }
    .sweet-alert .row{
        text-align: left;
    }
    .sweet-alert .jumbotron{
        padding: 20px;
        margin: 10px;
    }
    </style>

    <link href="https://cdn.datatables.net/select/1.4.0/css/select.dataTables.min.css" rel="stylesheet" />
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endpush

@section('content')
@include('common.status')
<div x-data>
    <div class="row clearfix">
        <div class="col-md-12 m-b-4">
            <h1 class="font-24">Virtual Account</h1>
        </div>
    </div>
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="body">
                    <ul class="nav nav-tabs tab-nav-right col-blue" role="tablist" id="tab-virtual-account">
                        <li class="active"><a href="#create" data-toggle="tab" class="col-blue"><i class="far fa-list-alt"></i>&nbsp;&nbsp;Buat Virtual Account</a></li>
                        <li><a href="#aktif" data-toggle="tab" class="col-blue">&nbsp;&nbsp;Virtual Account Aktif</a></li>
                        <li class="pull-right"><a href="#riwayat" data-toggle="tab" class="col-blue text-right">&nbsp;&nbsp;Riwayat</a></li>
                    </ul>
                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane fade in active" id="create">
                            <div class="row clearfix" x-show="$store.virtualAccount.showCreate">
                                <div class="col-sm-12">
                                    <div class="row clearfix">
                                        <div class="col-sm-12">
                                            <button class="btn btn-primary  pull-right" @click="$store.virtualAccount.bukaModal()">Tambah Tagihan</button>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover dataTable" id="table-list-tagihan">
                                                    <thead>
                                                        <tr>
                                                            <th width="20">Pilih</th>
                                                            <th>Kode Bayar</th>
                                                            <th>NOPD</th>
                                                            <th>Jenis Pajak</th>
                                                            <th>No. SKPD/STPD/SPPT</th>
                                                            <th>Jumlah Tagihan</th>
                                                            <th width="80">Status</th>
                                                            <th width="80"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>

                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 info-tagihan">
                                            <hr/>
                                            <div class="row">
                                                <div class="col-xs-8 col-md-2">
                                                    <p class="text-tagihan">Total Objek Pajak </p>
                                                </div>
                                                <div class="col-xs-4 col-md-2">
                                                    : <span x-text="$store.virtualAccount.create.totalObjek">0</span> / <span x-text="$store.virtualAccount.create.maxObjek">10</span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xs-8 col-md-2">
                                                    <p class="text-tagihan">Total Tagihan </p>
                                                </div>
                                                <div class="col-xs-4 col-md-2">
                                                    : <span x-text="$store.virtualAccount.getTotalTagihan()">Rp. 0</span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xs-8 col-md-2">
                                                    <p class="text-tagihan">Biaya Administrasi Bank </p>
                                                </div>
                                                <div class="col-xs-4 col-md-2">
                                                    : <span x-text="$store.virtualAccount.getBiayaAdmin()">Rp. 0</span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xs-8 col-md-2">
                                                    <p class="text-tagihan">Total Transfer Termasuk Biaya Administrasi Bank </p>
                                                </div>
                                                <div class="col-xs-4 col-md-2">
                                                    : <span x-text="$store.virtualAccount.getTotalTagihan_administrasi()">Rp. 0</span>
                                                </div>
                                            </div>
                                            <button class="btn btn-primary btn-lg btn-block" @click="$store.virtualAccount.simpanVirtualAccount()" x-bind:disabled="$store.virtualAccount.isLoading || !$store.virtualAccount.isValidCreate" x-text="$store.virtualAccount.isLoading ? 'Loading' : 'Simpan Virtual Account'"></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row clearfix" x-show="!$store.virtualAccount.showCreate">
                                <div class="col-sm-12">
                                    <h3>Total Tagihan</h3>
                                    <div class="jumbotron" style="padding-top: 30px; padding-bottom: 30px;">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <h3><center><span x-text="$store.virtualAccount.getTotalTagihan_administrasi()"></span></center></h3>
                                                <h5><center>Bayar Sebelum {{$estimasiMasaBerlaku}}</center></h3>
                                            </div>
                                        </div>
                                    </div>
                                    <h3>Pilih Bank</h3>
                                    <div class="row">
                                        <?php foreach ($listBank as $bankId => $bank) : ?>
                                            <div class="col-xs-6 col-md-3">
                                                <a href="javascript:void(0)" class="thumbnail" :class="{ 'active' : $store.virtualAccount.selectedBank == '{{$bankId}}'}" @click="$store.virtualAccount.selectedBank = '{{$bankId}}';">
                                                    <img src=" {{ asset($bank->imagepath) }}" />
                                                </a>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div x-show="$store.virtualAccount.listCaraBayar.hasOwnProperty($store.virtualAccount.selectedBank)">
                                        <h3>Cara Pembayaran</h3>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <ul class="nav nav-tabs tab-nav-right col-blue" role="tablist">
                                                    <template x-for="(caraBayar,index) in $store.virtualAccount.listCaraBayar[$store.virtualAccount.selectedBank]" :key="caraBayar.id">
                                                        <li :class="{ 'active' : index == 0}"><a :href="'#carabayar-'+caraBayar.id" data-toggle="tab" class="col-blue"><i class="far fa-list-alt"></i>&nbsp;&nbsp;<span x-text="caraBayar.name"></span></a></li>
                                                    </template>
                                                </ul>
                                                <div class="tab-content">
                                                    <template x-for="(caraBayar,index) in $store.virtualAccount.listCaraBayar[$store.virtualAccount.selectedBank]" :key="caraBayar.id">
                                                        <div role="tabpanel" class="tab-pane fade in " :class="{ 'active' : index == 0}" :id="'carabayar-'+caraBayar.id"">
                                                            <div class="row">
                                                                <div class="col-sm-12" style="padding-left:20px;">
                                                                    <template x-for="child in caraBayar.child" :key="child.id">
                                                                        <div>
                                                                            <h4 x-text="child.name"></h4>
                                                                            <template x-for="petunjuk in child.content">
                                                                                <div>
                                                                                    <span x-text="petunjuk.nomor +'. '+ petunjuk.deskripsi"></span><br/>
                                                                                </div>
                                                                            </template>
                                                                            <br/>
                                                                        </div>
                                                                    </template>
                                                                </div>
                                                            </div>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr/>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <button class="btn btn-info btn-lg" @click="$store.virtualAccount.showCreate = true" x-bind:disabled="$store.virtualAccount.isLoading">Kembali</button>
                                        </div>
                                        <div class="col-sm-6">
                                            <button class="btn btn-primary btn-lg pull-right" @click="$store.virtualAccount.prosesVirtualAccount()" x-bind:disabled="$store.virtualAccount.isLoading" x-text="$store.virtualAccount.isLoading ? 'Loading' : 'Proses'"></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div role="tabpanel" class="tab-pane fade in" id="aktif">
                            <template x-if="!$store.virtualAccount.getIsVaAktif()">
                                <div class="jumbotron">
                                    <h4>Virtual Account Belum Tersedia</h4>
                                </div>
                            </template>
                            <div class="row" x-show="$store.virtualAccount.getIsVaAktif() && !$store.virtualAccount.showCaraPembayaran">
                                <div class="col-sm-12">
                                    <div style="padding:0px 20px">
                                        <div class="row">
                                            <div class="col-sm-6"><h4>No. Virtual Account : <span x-text="$store.virtualAccount.aktif.noVa">-</span></h4></div>
                                            <div class="col-sm-6 pull-right text-right"><a href="{{ url('wp/virtual-account/cetak_invoice/'.$active['noVa']) }}" class="btn btn-info">Cetak Invoice</a></div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">Objek Pajak : <span x-text="$store.virtualAccount.aktif.totalObjek">0</span>/<span x-text="$store.virtualAccount.aktif.maxObjek">10</span></div>
                                            <div class="col-sm-6 pull-right text-right"><h4>Status: <span x-text="$store.virtualAccount.aktif.status">-</span></h4></div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">Total Tagihan : <span x-text="$store.virtualAccount.aktif.totalTagihan">-</span></div>
                                            <div class="col-sm-6 text-right">Masa Berlaku : <span x-text="$store.virtualAccount.aktif.masaBerlaku">0</span></div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">Biaya Administrasi : <span x-text="$store.virtualAccount.aktif.totalObjek">0</span> Objek x <span x-text="$store.virtualAccount.aktif.biaya_administrasi"></span> = <span x-text="$store.virtualAccount.aktif.biaya_administrasi_xbill">-</span></div>
                                        </div>
                                        <strong>
                                        <div class="row">
                                            <div class="col-sm-6">Total Transfer Termasuk Biaya Administrasi Bank : <span x-text="$store.virtualAccount.aktif.totalTagihan_jumlh_transaksi">-</span></div>
                                        </div>
                                        </strong>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <table class="table table-bordered table-striped table-hover dataTable" id="table-list-tagihan-aktif">
                                                <thead>
                                                    <tr>
                                                        <th>Kode Bayar</th>
                                                        <th>NOPD</th>
                                                        <th>Jenis Pajak</th>
                                                        <th>No. SKPD/STPD/SPPT</th>
                                                        <th>Jumlah Tagihan</th>
                                                        <th width="80">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <button class="btn btn-info btn-lg btn-block" @click="$store.virtualAccount.editVirtualAccount()">Edit Virtual Account</button>
                                        </div>
                                        <div class="col-sm-4">
                                            <button class="btn btn-danger btn-lg btn-block" @click="$store.virtualAccount.bukaModalCancel()">Batal Virtual Account</button>
                                        </div>
                                        <div class="col-sm-4">
                                            <button class="btn btn-primary btn-lg btn-block" @click="$store.virtualAccount.showCaraPembayaran = true">Cara Pembayaran </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row" x-show="$store.virtualAccount.showCaraPembayaran">
                                <div class="col-sm-12">
                                    <div class="jumbotron">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <h5>No. Virtual Account</h5>
                                                <h3><span x-text="$store.virtualAccount.aktif.noVa"></span> <button id="btn-copy-paste" class="btn btn-sm" style="box-shadow:none;" ><i class="fa fa-paste"></i></button></h3>
                                            </div>
                                            <div class="col-sm-6 ">
                                                <h5>Masa Berlaku</h5>
                                                <h3><span x-text="$store.virtualAccount.aktif.masaBerlaku"></span></h3>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6 ">
                                                <h5>Total Tagihan</h5>
                                                <h3><span x-text="$store.virtualAccount.aktif.totalTagihan"></span></h3>
                                            </div>
                                            <div class="col-sm-6">
                                                <h5>Biaya Administrasi</h5>
                                                <h3><span x-text="$store.virtualAccount.aktif.totalObjek">0</span> Objek x <span x-text="$store.virtualAccount.aktif.biaya_administrasi"></span> = <span x-text="$store.virtualAccount.aktif.biaya_administrasi_xbill">-</span></h3>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <h5>Total Transfer Termasuk Biaya Administrasi Bank</h5>
                                                <h3><span x-text="$store.virtualAccount.aktif.totalTagihan_jumlh_transaksi">-</span></h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <h4>Cara Pembayaran</h4>
                                            <ul class="nav nav-tabs tab-nav-right col-blue" role="tablist">
                                                <template x-for="(caraBayar,index) in $store.virtualAccount.aktif.caraBayar" :key="caraBayar.id">
                                                    <li :class="{ 'active' : index == 0}"><a :href="'#carabayar-'+caraBayar.id" data-toggle="tab" class="col-blue"><i class="far fa-list-alt"></i>&nbsp;&nbsp;<span x-text="caraBayar.name"></span></a></li>
                                                </template>
                                            </ul>
                                            <div class="tab-content">
                                                <template x-for="(caraBayar,index) in $store.virtualAccount.aktif.caraBayar" :key="caraBayar.id">
                                                    <div role="tabpanel" class="tab-pane fade in " :class="{ 'active' : index == 0}" :id="'carabayar-'+caraBayar.id"">
                                                        <div class="row">
                                                            <div class="col-sm-12" style="padding-left:20px;">
                                                                <template x-for="child in caraBayar.child" :key="child.id">
                                                                    <div>
                                                                        <h4 x-text="child.name"></h4>
                                                                        <template x-for="petunjuk in child.content">
                                                                            <div>
                                                                                <span x-text="petunjuk.nomor +'. '+ petunjuk.deskripsi"></span><br/>
                                                                            </div>
                                                                        </template>
                                                                        <br/>
                                                                    </div>
                                                                </template>
                                                            </div>
                                                        </div>
                                                </template>
                                            </div>
                                            <button class="btn btn-primary btn-lg pull-right" @click="$store.virtualAccount.showCaraPembayaran = false">Kembali</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div role="tabpanel" class="tab-pane fade in" id="riwayat">
                            <div class="row clearfix" x-show="$store.virtualAccount.hideDetail">
                                <div class="col-sm-12" style="margin-bottom:0px">
                                    <template x-for="riwayat in $store.virtualAccount.riwayat" :key="riwayat.id">
                                        <div class="panel panel-default">
                                            <div class="panel-body">
                                                <div class="row" >
                                                    <div class="col-sm-6"><h4>No. Virtual Account : <span x-text="riwayat.noVa"></span></h4></div>
                                                    <div class="col-sm-6 pull-right text-right"><h4>Status: <span x-text="riwayat.status"></span></h4></div>
                                                </div>
                                                <div style="padding:0px 20px;">
                                                    <div class="row">
                                                        <div class="col-sm-6">Objek Pajak: <span x-text="riwayat.totalObjek"></span>/10</div>
                                                        <div x-show="riwayat.channel != ''">
                                                            <div class="col-sm-6 pull-right text-right">Dibayar Tgl : <span x-text="riwayat.tanggalBayar"></span></div>
                                                        </div>
                                                        <div x-show="riwayat.channel == ''">
                                                            <div class="col-sm-6 pull-right text-right">Masa Berlaku : <span x-text="riwayat.masaBerlaku"></span></div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-6">Total Tagihan : <span x-text="riwayat.totalTagihan"></span></div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-6">Biaya Administrasi : <span x-text="riwayat.totalObjek">0</span> Objek x <span x-text="riwayat.biaya_administrasi"></span> = <span x-text="riwayat.biaya_administrasi_xbill">-</span></div>
                                                    </div>
                                                    <strong>
                                                    <div class="row">
                                                        <div class="col-sm-6">Total Transfer Termasuk Biaya Administrasi Bank : <span x-text="riwayat.totalTagihan_jumlh_transaksi">-</span></div>
                                                    </div>
                                                    </strong>
                                                </div>
                                                <button class="btn btn-primary btn-lg btn-block" @click="$store.virtualAccount.setDetail(riwayat);" x-bind:disabled="$store.virtualAccount.isLoading" x-text="$store.virtualAccount.isLoading ? 'Loading' : 'Detail Virtual Account'"></button>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="$store.virtualAccount.riwayat.length == 0">
                                        <div class="jumbotron">
                                            <h4>Riwayat Belum Tersedia</h4>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            <div class="row clearfix" x-show="!$store.virtualAccount.hideDetail">
                                <div class="col-sm-12" style="margin-bottom:0px">
                                    <div class="panel panel-default">
                                        <div class="panel-body">
                                            <div class="row" >
                                                <div class="col-sm-6"><h4>No. Virtual Account : <span x-text="$store.virtualAccount.detail.noVa"></span></h4></div>
                                                <div class="col-sm-6 pull-right text-right"><h4>Status: <span x-text="$store.virtualAccount.detail.status"></span></h4></div>
                                            </div>
                                            <div style="padding:0px 20px;">
                                                <div class="row">
                                                    <div class="col-sm-6">Objek Pajak: <span x-text="$store.virtualAccount.detail.totalObjek"></span>/10</div>
                                                    <div x-show="$store.virtualAccount.detail.channel != ''">
                                                        <div class="col-sm-6 pull-right text-right">Dibayar Tgl : <span x-text="$store.virtualAccount.detail.tanggalBayar"></span></div>
                                                    </div>
                                                    <div x-show="$store.virtualAccount.detail.channel == ''">
                                                        <div class="col-sm-6 pull-right text-right">Masa Berlaku : <span x-text="$store.virtualAccount.detail.masaBerlaku"></span></div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-6">Total Tagihan : <span x-text="$store.virtualAccount.detail.totalTagihan"></span></div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-6">Biaya Administrasi : <span x-text="$store.virtualAccount.detail.totalObjek">0</span> Objek x <span x-text="$store.virtualAccount.detail.biaya_administrasi"></span> = <span x-text="$store.virtualAccount.detail.biaya_administrasi_xbill">-</span></div>
                                                </div>
                                                <strong>
                                                <div class="row">
                                                    <div class="col-sm-6">Total Transfer Termasuk Biaya Administrasi Bank : <span x-text="$store.virtualAccount.detail.totalTagihan_jumlh_transaksi">-</span></div>
                                                </div>
                                                </strong>
                                            </div>
                                            <table class="table table-bordered table-striped table-hover dataTable" id="table-list-tagihan-detail">
                                                <thead>
                                                    <tr>
                                                        <th>Kode Bayar</th>
                                                        <th>NOPD</th>
                                                        <th>Jenis Pajak</th>
                                                        <th>No. SKPD/STPD/SPPT</th>
                                                        <th>Jumlah Tagihan</th>
                                                        <th width="80">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <button class="btn btn-primary btn-lg btn-block" @click="$store.virtualAccount.hideDetail = true">Kembali</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- DETAIL INFO -->
    <div class="modal fade" id="modal-list-tagihan" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Tagihan </h4>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" method="POST" id="form-search-tagihan">
                        @csrf
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="input-group">
                                    <?php foreach ($listBerdasarkan as $valueBerdasarkan => $textBerdasarkan) :
                                        $selected = $valueBerdasarkan == 'kodebayar' ? "checked" : "";
                                    ?>
                                        <input name="berdasarkan" type="radio" x-model="$store.virtualAccount.modal.berdasarkan" id="checkbox-<?= $valueBerdasarkan;?>" <?=$selected; ?> class="with-gap radio-col-green" value="<?= $valueBerdasarkan; ?>">
                                        <label for="checkbox-<?= $valueBerdasarkan; ?>"> <?=$textBerdasarkan; ?></label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <template x-if="$store.virtualAccount.modal.berdasarkan == 'kodebayar'">
                            <div class="row" >
                                <div class="col-sm-4">
                                    <label class="form-label">Jenis Pajak</label>
                                    {{ Form::select('jenis_pajak', [null => '-- Pilih jenis Pajak --'] + $listJenisPajak, null, ['class' => 'form-control show-tick', 'x-model' => '$store.virtualAccount.modal.jenis_pajak']) }}
                                </div>
                                <div class="col-sm-3">
                                    <label class="form-label">NOPD</label>
                                    {{ Form::text('nopd', null, ['class' => 'form-control show-tick', 'x-model' => '$store.virtualAccount.modal.nopd']) }}
                                </div>
                                <div class="col-sm-3">
                                    <label class="form-label">No. SKPD/STPD</label>
                                    {{ Form::text('noskpd', null, ['class' => 'form-control show-tick', 'x-model' => '$store.virtualAccount.modal.noskpd']) }}
                                </div>
                                <div class="col-sm-2">
                                    <div class="input-group">
                                        <label class="form-label" style="color:white">NOPD</label>
                                        <button type="submit" class="btn btn-primary form-control" x-bind:disabled="$store.virtualAccount.isLoading" x-text="$store.virtualAccount.isLoading ? 'Loading' : 'Cari'"></button>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <template x-if="$store.virtualAccount.modal.berdasarkan != 'kodebayar'">
                            <div class="row">
                                <div class="col-sm-4">
                                    <label class="form-label">Sumber Tagihan</label>
                                    {{ Form::select('sumber_tagihan', $listSumberTagihan, null, ['class' => 'form-control show-tick',  'x-model' => '$store.virtualAccount.modal.sumberTagihan']) }}
                                </div>
                                <template x-if="$store.virtualAccount.modal.sumberTagihan == 'nik'">
                                    <div class="col-sm-3">
                                        <label class="form-label">Jenis Pajak</label>
                                        {{ Form::select('jenis_pajak', [null => '-- Pilih jenis Pajak --'] + $listJenisPajakNik, null, ['class' => 'form-control show-tick', 'x-model' => '$store.virtualAccount.modal.jenis_pajak']) }}
                                    </div>
                                </template>
                                <template x-if="$store.virtualAccount.modal.sumberTagihan == 'skpd'">
                                    <div>
                                        <div class="col-sm-3">
                                            <label class="form-label">Jenis Pajak</label>
                                            {{ Form::select('jenis_pajak', [null => '-- Pilih jenis Pajak --'] + $listJenisPajak, null, ['class' => 'form-control show-tick', 'x-model' => '$store.virtualAccount.modal.jenis_pajak']) }}
                                        </div>
                                        <div class="col-sm-3" >
                                            <label class="form-label">Nomor SKPD/STPD/NOPD</label>
                                            {{ Form::text('noskpd', null, ['class' => 'form-control show-tick', 'x-model' => '$store.virtualAccount.modal.noskpd']) }}
                                        </div>
                                    </div>
                                </template>
                                <div class="col-sm-2">
                                    <div class="input-group">
                                        <label class="form-label" style="color:white">NOPD</label>
                                        <button type="submit" class="btn btn-primary form-control" x-bind:disabled="$store.virtualAccount.isLoading" x-text="$store.virtualAccount.isLoading ? 'Loading' : 'Cari'">Cari</button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </form>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover dataTable" id="table-list-tagihan-search">
                                    <thead>
                                        <tr>
                                            <th>Pilih</th>
                                            <th>Kode Bayar</th>
                                            <th>NOPD</th>
                                            <th>Jenis Pajak</th>
                                            <th>No. SKPD/STPD/SPPT</th>
                                            <th>Jumlah Tagihan</th>
                                            <th width="80">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Kembali</button>
                    <button type="button" class="btn btn-primary" @click="$store.virtualAccount.tambahTagihan()">Tambah</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-cancel" role="dialog">
        <div class="modal-dialog modal-md" role="document" style="padding-top: 15%;">
            <div class="modal-content text-center">
                <div class="modal-body">
                    <img src="{{ asset('images/warning.png') }}"><br>
                    <h3>Perhatian!</h3>
                    <p>"Apakah anda yakin untuk membatalkan virtual account?"</p>
                </div>
                <div class="modal-footer text-center-imp" style="text-align: center;">
                    <button class="btn btn-lg bg-info waves-effect" onclick='$("#modal-cancel").modal("hide")'>Tidak Jadi</button>
                    <!-- <a href="{{ url('wp/virtual-account/cancel/'.$active['noVa']) }}" class="btn btn-lg bg-green col-white waves-effect">Ya</a> -->
                    <form action="{{ url('wp/virtual-account/cancel/'.$active['noVa']) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-lg bg-red col-white waves-effect">Ya, Saya Yakin</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-loader" role="dialog">
        <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <img src="{{asset('images/loader.gif')}}"><br>
                Please Wait... <br>
                    Loading Data...
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/clipboard@2.0.10/dist/clipboard.min.js"></script>>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
    <script src="{{asset('template/toastr')}}/build/toastr.min.js"></script>

    <script>
    function formatCurrency(num)
    {
        return num.toFixed(0).toString().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1.");
    }

    document.addEventListener('alpine:init', () => {
        Alpine.store('virtualAccount', {
            modalElement: $("#modal-list-tagihan"),
            modalElementCancel: $("#modal-cancel"),
            tableSearch: $("#table-list-tagihan-search"),
            tableDetail: $("#table-list-tagihan-detail"),
            tableCreate: $("#table-list-tagihan"),
            tableAktif: $("#table-list-tagihan-aktif"),
            showCaraPembayaran: false,
            hideDetail: true,
            showCreate: true,
            isLoading: false,
            selectedBank: '',
            isConfirmedAktif: false,
            isValidCreate: false,
            listCaraBayar: @json($listCaraBayar),
            modal: {
                berdasarkan: 'kodebayar',
                sumberTagihan: 'nik',
                selected : [],
            },
            setStorage: function () {
                if (typeof(Storage) !== "undefined") localStorage.setItem("virtualAccount.listInCreateTables", JSON.stringify(this.tableCreate.DataTable().rows().data().toArray()));
            },
            getStorage: function(){
                if (typeof(Storage) !== "undefined") {
                    var inStorage = localStorage.getItem("virtualAccount.listInCreateTables");
                    if (inStorage) return JSON.parse(inStorage);
                }
                return [];
            },
            removeStorage: function(){
                if (typeof(Storage) !== "undefined") localStorage.removeItem("virtualAccount.listInCreateTables");
            },
            deleteRow: function (obj, $el, item){
                this.tableCreate.DataTable().row( $($el).parents('tr') ).remove().draw();
                this.hitungTagihan();
                this.setStorage();
            },
            create: { dataSet: [], totalObjek: 0, maxObjek: 10, tagihan: 0, selected: [], },
            aktif: @json($active),
            detail: {
                dataSet: [],
                totalObjek: 0,
                maxObjek: 10,
                totalTagihan: 0,
                biaya_administrasi: 0,
                biaya_administrasi_xbill: 0,
                totalTagihan_jumlh_transaksi: 0,
                noVa: '',
                status: '',
                masaBerlaku: '',
            },
            riwayat: @json($history),
            setLoading: function(isLoading){
                this.isLoading = isLoading;
                if (isLoading){
                    $('#modal-loader').modal({backdrop: false});
                } else {
                    $('#modal-loader').modal('hide');
                }
            },
            bukaModal: function () {
                this.modalElement.modal('show');
            },
            bukaModalCancel: function () {
                this.modalElementCancel.modal('show');
            },
            editVirtualAccount: function () {
                this.confirmationEditVaAktif().then(isConfirmed => {
                    if (isConfirmed){
                        var datatable = this.tableCreate.DataTable();
                        var listInTablesAktif = $("#table-list-tagihan-aktif").DataTable().rows().data();
                        datatable.rows().remove();
                        if (listInTablesAktif.length > 0){
                            datatable.rows.add(listInTablesAktif).draw();
                        }
                        this.hitungTagihan();
                        this.showCreate = true;
                        $('#tab-virtual-account a[href="#create"]').tab('show')
                    }
                });
            },
            hitungTagihan: function(){
                this.create.totalObjek = 0;
                this.create.tagihan = 0;
                this.create.biaya_administrasi = 0;
                this.create.totalTagihan_jumlh_transaksi = 0;
                const checkedItem = this.getListChecked();
                checkedItem.forEach((item) => {
                    this.create.totalObjek++;
                    this.create.tagihan += parseFloat(item.nilai);
                    this.create.biaya_administrasi += parseFloat(2000);
                    this.create.totalTagihan_jumlh_transaksi += parseFloat(item.nilai) + 2000;
                })

                this.isValidCreate = checkedItem.length > 0;
            },
            tambahTagihan: function () {
                var selected = Object.values(this.modal.selected);
                if (selected.length > 0){
                    var datatable = this.tableCreate.DataTable();
                    var listInTables = datatable.rows().data();
                    selected = selected.filter(function (item){
                        var result = true;
                        for (i = 0; i < listInTables.length; i++){
                            if (listInTables[i].id == item.id){
                                result = false;
                                break;
                            }
                        }
                        return result;
                    });

                    if (listInTables.length + selected.length <= this.create.maxObjek){
                        datatable.rows.add(selected).draw();
                        this.hitungTagihan();
                        $("#table-list-tagihan-search input[type='checkbox']").prop('checked', false);
                        this.modal.selected = [];
                        this.modalElement.modal('hide');
                        this.setStorage();
                    } else {
                        toastr.error(`Jumlah objek dalam Tagihan maksimum ${this.create.maxObjek}`);
                    }
                }
            },
            selectItem: function(obj, $el, item){
                if ($el.checked){
                    this[item].selected[obj.id] = obj;
                }else {
                    delete this[item].selected[obj.id];
                }
                if (item == 'create') this.hitungTagihan();
            },
            getDetail: function (riwayat){
                this.setLoading(true);
                $.ajax({
                    url: "{{ url('wp/virtual-account')}}/"+riwayat.id,
                    dataType: "json",
                    type: "GET",
                    success: (response) => {
                        if (response.status){
                            this.setLoading(false);
                            this.riwayat.map(function(item) {
                                if (item.id == riwayat.id){
                                    item.dataSet = response.data;
                                    return item;
                                }
                                return item;
                            })
                            this.setDetailInfo(riwayat);
                        } else {
                            toastr.error(response.message)
                            this.setLoading(false);
                        }
                    },
                    error: (err, response, test, as) => {
                        this.setLoading(false);
                    }
                })
            },
            setDetail: function (riwayat){
                if (riwayat.dataSet.length == 0){
                    this.getDetail(riwayat);
                } else {
                    this.setDetailInfo(riwayat);
                }
            },
            setDetailInfo: function(riwayat){
                var datatable = this.tableDetail.DataTable();
                datatable.clear();
                if (riwayat.dataSet.length > 0)
                    datatable.rows.add(riwayat.dataSet);
                datatable.draw();
                this.detail = riwayat;
                this.hideDetail = false;
            },
            getListChecked: function(){
                var listInTables = this.tableCreate.DataTable().rows().data();
                $('#table-list-tagihan input[type="checkbox"]').each(function(index, item) {
                    if (!$(item).is(":checked")){
                        delete listInTables[index];
                    }
                });
                return listInTables.filter(() => true).toArray();
            },
            getTotalTagihan: function(){
                if (this.create && this.create.tagihan)
                    return 'Rp. '+ formatCurrency(this.create.tagihan);
                return 'Rp. '+ formatCurrency(0);
            },
            getBiayaAdmin: function(){
                if (this.create && (this.create.biaya_administrasi))
                    return 'Rp. '+ formatCurrency(this.create.biaya_administrasi);
                return 'Rp. '+ formatCurrency(0);
            },
            getTotalTagihan_administrasi: function(){
                if (this.create && (this.create.totalTagihan_jumlh_transaksi))
                    return 'Rp. '+ formatCurrency(this.create.totalTagihan_jumlh_transaksi);
                return 'Rp. '+ formatCurrency(0);
            },
            getIsVaAktif: function (){
                return this.aktif.noVa != '';
            },
            confirmationEditVaAktif: function(){
                return this.confirmationVaAktif({
                    title: "Edit Virtual Account?",
                    text: `Dengan melakukan Edit Virtual Account, maka Virtual Account aktif sebelumnya akan dibatalkan<hr/>`,
                    html: true,
                    type: "info",
                    showCancelButton: true,
                    confirmButtonColor: "#1f91f3",
                    confirmButtonText: "Lanjutkan",
                    cancelButtonText: "Kembali",
                });
            },
            confirmationVaAktif: function(opt){
                const options = opt || {
                    title: "Simpan Virtual Account?",
                    text: `Terdapat Tagihan Virtual Account Aktif yang belum terbayarkan <br/>dengan detail Tagihan:<br/>
                    <div class="jumbotron">
                        <div class="row">
                            <div class="col-sm-6">
                                <div>No. Virtual Account</div>
                                <h5 x-text="'${this.aktif.noVa}'"></h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 ">
                                <div>Total Tagihan</div>
                                <h5 x-text="'${this.aktif.totalTagihan}'"></h5>
                            </div>
                            <div class="col-sm-6 ">
                                <div>Status</div>
                                <h5 x-text="'${this.aktif.status}'"></h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 ">
                                <div>Biaya Administrasi Bank</div>
                                <h5 x-text="'${this.aktif.biaya_administrasi_xbill}'"></h5>
                            </div>
                            <div class="col-sm-6 ">
                                <div>Total Transfer Termasuk Biaya Administrasi Bank</div>
                                <h5 x-text="'${this.aktif.totalTagihan_jumlh_transaksi}'"></h5>
                            </div>
                        </div>
                    </div>
                    Dengan melakukan <b>Proses Tagihan Baru</b>, maka Virtual Account Aktif sebelumnya akan dibatalkan<hr/>`,
                    html: true,
                    type: "info",
                    showCancelButton: true,
                    confirmButtonColor: "#1f91f3",
                    confirmButtonText: "Proses Tagihan Baru",
                    cancelButtonText: "Batal",
                };
                return new Promise((resolve) => {
                    if (this.getIsVaAktif())
                        swal(options, (value) => resolve(value))
                    else
                        resolve(true);
                });
            },
            resetVirtualAccount: function(data){
                this.tableCreate.DataTable().rows().remove().draw();
                if (data.hasOwnProperty('active'))  this.aktif = data.active;
                if (data.hasOwnProperty('history')) this.riwayat = data.history;
                var datatableAktif = $("#table-list-tagihan-aktif").DataTable();
                datatableAktif.clear().rows.add(this.aktif.dataSet).draw();
                this.hitungTagihan();
                this.showCreate = true;
                $('#tab-virtual-account a[href="#aktif"]').tab('show');
            },
            prosesVirtualAccount: function(){
                this.setLoading(true);
                $.ajax({
                    url: "{{url('wp/virtual-account')}}",
                    dataType: "json",
                    type: "POST",
                    data: { _token: '{{ csrf_token() }}', list: this.getListChecked(), bank: this.selectedBank},
                    success: (response) => {
                        if (response.status){
                            this.removeStorage();
                            swal({
                                title: "Berhasil!",
                                text: response.message,
                                type: 'success',
                            }, () => {
                                this.resetVirtualAccount(response);
                            });
                        } else {
                            toastr.error(response.message)
                        }
                        this.setLoading(false);
                    },
                    error: (err, response, test, as) => {
                        toastr.error("Terjadi kesalahan. Silahkan hubungi administrator!")
                        this.setLoading(false);
                    }
                });
            },
            simpanVirtualAccount: function (){
                this.confirmationVaAktif().then(isConfirmed => {
                    if (isConfirmed){
                        this.showCreate = false;
                    }
                })
            }
        })
    })

    $(function() {
        $(document).ready(function () {
            const defaultSettingTable = {
                dom: '{table}',
                data: Alpine.store('virtualAccount').create.dataSet,
                columnDefs: [{
                        orderable: false,
                        targets: 0,
                        render: function(data, type, row, meta ){
                            var selectedItem = Alpine.store('virtualAccount').modal.selected;
                            const isChecked = selectedItem.hasOwnProperty(row.id) ? 'checked="checked"' : "";
                            const checkboxName = 'checkbox'+meta.settings.sTableId+'-'+meta.row;
                            const myObj = JSON.stringify(row);
                            const storeName = meta.settings.sTableId == 'table-list-tagihan-search' ? 'modal' : 'create';
                            return `<div class="form-group"><input type="checkbox" id="${checkboxName}" class="filled-in chk-col-blue" ${isChecked} value="${data}" @change='$store.virtualAccount.selectItem(${myObj}, $el, "${storeName}")'><label for="${checkboxName}"></label></div>`;
                        },
                    },
                    { className: "text-right", "targets": [ 5 ] }
                ],
                order: [
                    [1, 'asc']
                ],
                language: {
                    emptyTable: 'Tagihan tidak ditemukan'
                },
                columns: [
                    { title: 'Pilih', data: 'kodebayar' },
                    { title: 'Kode Bayar', data: 'kodebayar' },
                    { title: 'NOPD', data: 'nopd' },
                    { title: 'Jenis Pajak', data: 'jenispajak' },
                    { title: 'No. SKPD/STPD/SPPT', data: 'noskpd'},
                    { title: 'Jumlah Tagihan', data: 'jumlah'},
                    { title: 'Status', data: 'status'},
                ],
                paging: false,
                lengthChange: false,
                info: false,
                searching: false,
            };

            function objectifyForm(formArray) {
                //serialize data function
                var returnArray = {};
                for (var i = 0; i < formArray.length; i++){
                    returnArray[formArray[i]['name']] = formArray[i]['value'];
                }
                return returnArray;
            }

            const ajaxOptions = {
                url: "{{url('wp/virtual-account/search')}}",
                dataType: "json",
                type: "POST",
                data: function(d) {
                    return $.extend( {}, d,objectifyForm($("#form-search-tagihan").serializeArray()));
                },
            };

            $("#table-list-tagihan").DataTable({
                ...defaultSettingTable,
                data: Alpine.store('virtualAccount').getStorage(),
                columns: [
                    { title: 'Pilih', data: 'kodebayar' },
                    { title: 'Kode Bayar', data: 'kodebayar' },
                    { title: 'NOPD', data: 'nopd' },
                    { title: 'Jenis Pajak', data: 'jenispajak' },
                    { title: 'No. SKPD/STPD/SPPT', data: 'noskpd'},
                    { title: 'Jumlah Tagihan', data: 'jumlah'},
                    { title: 'Status', data: 'status'},
                    { title: 'Action', data: 'status'},
                ],
                columnDefs: [{
                        orderable: false,
                        targets: 0,
                        render: function(data, type, row, meta ){
                            var selectedItem = Alpine.store('virtualAccount').modal.selected;
                            const isChecked = selectedItem.hasOwnProperty(row.id) ? 'checked="checked"' : "";
                            const checkboxName = 'checkbox'+meta.settings.sTableId+'-'+meta.row;
                            const myObj = JSON.stringify(row);
                            const storeName = meta.settings.sTableId == 'table-list-tagihan-search' ? 'modal' : 'create';
                            return `<div class="form-group"><input type="checkbox" id="${checkboxName}" class="filled-in chk-col-blue" ${isChecked} value="${data}" @change='$store.virtualAccount.selectItem(${myObj}, $el, "${storeName}")'><label for="${checkboxName}"></label></div>`;
                        },
                    },
                    { className: "text-right", "targets": [ 5 ] },
                    {
                        orderable: false,
                        targets: 7,
                        className: "text-center",
                        render: function(data, type, row, meta ){
                            const myObj = JSON.stringify(row);
                            const storeName = meta.settings.sTableId == 'table-list-tagihan-search' ? 'modal' : 'create';
                            return `<a href="javascript:void(0);" @click='$store.virtualAccount.deleteRow(${myObj}, $el, "${storeName}")'><i class="fas fa-trash"></i></a>`;
                        },
                    },
                ]
            });
            const tableTagihanSearch = $("#table-list-tagihan-search")
            .DataTable({
                ...defaultSettingTable,
                data: [],
                processing: true,
                serverSide: true,
                ajax: ajaxOptions,
                paging: true,
                dom: '<"top"i>rt<"bottom"flp><"clear">',
                // deferLoading: true,
                // destroy : true
            });

            const settingTable = {
                ...defaultSettingTable,
                data: Alpine.store('virtualAccount').aktif.dataSet,
                columns: [
                    { title: 'Kode Bayar', data: 'kodebayar' },
                    { title: 'NOPD', data: 'nopd' },
                    { title: 'Jenis Pajak', data: 'jenispajak' },
                    { title: 'No. SKPD/STPD/SPPT', data: 'noskpd'},
                    { title: 'Jumlah Tagihan', data: 'jumlah'},
                    { title: 'Status', data: 'status'}
                ],
                columnDefs: [
                    { className: "text-right", "targets": [ 4 ] },
                ]
            };

            $("#table-list-tagihan-aktif").DataTable(settingTable);
            $("#table-list-tagihan-detail").DataTable(settingTable);

            $("#form-search-tagihan").on('submit', function(e) {
                Alpine.store('virtualAccount').setLoading(true);
                e.preventDefault();
                $.ajax({
                    ...ajaxOptions,
                    data: $(this).serialize()+'&validasi=1',
                    success: function(response){
                        if (response.status){
                            tableTagihanSearch.ajax.reload(function() {
                                Alpine.store('virtualAccount').setLoading(false);
                            });
                        } else {
                            toastr.error(response.message)
                            Alpine.store('virtualAccount').setLoading(false);
                        }
                    },
                    error: function(err, response, test, as){
                        Alpine.store('virtualAccount').setLoading(false);
                    }
                })

            });
        });

        new ClipboardJS('#btn-copy-paste', {
            text: function(trigger) {
                return Alpine.store('virtualAccount').aktif.noVa;
            }
        });

        $('#table-list-tagihan-search').on('processing.dt', function ( e, settings, processing ) {
            Alpine.store('virtualAccount').setLoading(processing);
        });
    });
</script>
@endpush
