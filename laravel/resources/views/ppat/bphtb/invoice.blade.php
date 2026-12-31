@extends('layouts.homebsbppat')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">INVOICE - BPHTB</h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    Faktur Pembayaran [{{$mbayarpajak->kode}}]
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-6">
                        <img src="{{asset('images/logo.png')}}" style="height:70px;" class="img-responsive">
                    </div>
                    <div class="col-md-6 text-right">
                        <h5 class="col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h5>
                        <p>Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</p>
                    </div>
                </div>
                <hr>
                <div class="row clearfix">
                    <div class="col-md-6">
                        <h4>Data Wajib Pajak</h4>
                        <p>
                            <strong>{{$mbayarpajak->bphtb->namawp}}</strong><br>
                            <?php
                            $alamatwp = $mbayarpajak->bphtb->alamatwp;
                            if (!empty($mbayarpajak->bphtb->rtwp && !empty($mbayarpajak->bphtb->rwwp))) {
                                $kdposwp = !empty($mbayarpajak->bphtb->kdposwp) ? ' KODEPOS '.$mbayarpajak->bphtb->kdposwp : '';
                                $alamatwp = $mbayarpajak->bphtb->alamatwp.' RT. '.$mbayarpajak->bphtb->rtwp.' RW. '.$mbayarpajak->bphtb->rwwp.$kdposwp;
                            }
                            ?>
                            {{$alamatwp}}<br>
                            KELURAHAN <strong>{{$mbayarpajak->bphtb->kelurahanwp}}</strong><br>
                            KECAMATAN <strong>{{$mbayarpajak->bphtb->kecamatanwp}}</strong>
                        </p><br>
                        @if(!empty($mbayarpajak->bphtb->ppat))
                        <h4>Data PPAT</h4>
                        <p>
                            <strong>{{$mbayarpajak->bphtb->namaPPAT->nama_bpn}}</strong><br>
                            [{{$mbayarpajak->bphtb->namaPPAT->no_sk}}]
                        </p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h4>Data Objek Pajak</h4>
                        <table class="table">
                            <tr>
                                <th>Nomor Objek Pajak</th>
                                <th>{{$mbayarpajak->bphtb->nop}}</th>
                            </tr>
                            <tr>
                                <?php
                                $alamatop = $mbayarpajak->bphtb->alamatop;
                                if (!empty($mbayarpajak->bphtb->rtop && !empty($bphtb->rwop))) {
                                    $kdposop = !empty($mbayarpajak->bphtb->kdposop) ? ' KODEPOS '.$mbayarpajak->bphtb->kdposop : '';
                                    $alamatop = $mbayarpajak->bphtb->alamatop.' RT. '.$mbayarpajak->bphtb->rtop.' RW. '.$mbayarpajak->bphtb->rwop.$kdposop;
                                }
                                ?>
                                <th>Alamat Objek Pajak</th>
                                <td>{{$alamatop}}</td>
                            </tr>
                            <tr>
                                <th>Jenis Perolehan</th>
                                <td>{{jenisperolehan($mbayarpajak->bphtb->jenisperolehanbphtbid)}}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <hr>
                <div class="row clearfix">
                    <div class="col-md-6">
                        <table class="table">
                            <tr>
                                <th>Kode Bayar</th>
                                <th>{{$mbayarpajak->kodebayar}}</th>
                            </tr>
                            <tr>
                                <th>Kanal Pembayaran</th>
                                <td>{{$mbayarpajak->carabayar->parent->deskripsi}}</td>
                            </tr>
                            <tr>
                                <th>Nama Bank</th>
                                <td>{{$mbayarpajak->carabayar->deskripsi}}</td>
                            </tr>
                            <tr>
                                <th class="col-red" colspan="2">Kode Bayar ini hanya berlaku selama 14 Hari terhitung sejak tanggal Kode Bayar dibuat</th>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table">
                            <tr>
                                <th>Nilai Pokok</th>
                                <th>{{fnumber($mbayarpajak->dbayarpajak->pokok)}}</th>
                            </tr>
                            <tr>
                                <th>Nilai Bunga</th>
                                <td>{{$mbayarpajak->dbayarpajak->bunga}}</td>
                            </tr>
                            <tr>
                                <th>Nilai Denda</th>
                                <td>{{$mbayarpajak->dbayarpajak->denda}}</td>
                            </tr>
                            <tr>
                                <th>Nilai Sanksi</th>
                                <td>{{$mbayarpajak->dbayarpajak->sanksi}}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-12 text-right p-r-70">
                        Tanggal Buat Kode Bayar : {{$mbayarpajak->tglpermohonan}}
                        <h3>Total:</h3>
                        <h3>Rp. {{fnumber($mbayarpajak->dbayarpajak->pokok)}}</h3>
                    </div>
                    <div class="col-md-12 font-11">
                        <h4>Cara Pembayaran</h4>
                        @foreach($mbayarpajak->carabayar->petunjukbayar as $petunjuk)
                        {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                        @endforeach
                    </div>
                    <div class="col-md-12">
                        <a href="{{url('ppat/pembayaran/bphtb')}}" class="btn btn-primary pull-right">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection