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
                            <strong>{{$objek_pajak->nama}}</strong><br>
                            <?php
                            $alamatwp = $objek_pajak->alamat;
                        if (!empty($objek_pajak->rt && !empty($objek_pajak->rw))) {
                            $kdposwp = !empty($objek_pajak->kd_pos) ? ' KODEPOS '.$objek_pajak->kd_pos : '';
                            $alamatwp = $objek_pajak->alamat;
                        }
                        ?>
                        <?php
                        if($wwp == 1){
                        ?>
                        {{$alamatwp}}<br>
                        KELURAHAN <strong>{{$objek_pajak->kelurahan_huni}}</strong><br>
                        KECAMATAN <strong>{{$objek_pajak->kecamatan_huni}}</strong><br>
                        KOTA <strong>{{$objek_pajak->kota_huni}}</strong>
                        </p><br>
                        <?php
                        }else{
                        ?>
                        {{$alamatwp}}<br>
                        KELURAHAN <strong>{{$objek_pajak->kelurahan_badan}}</strong><br>
                        KECAMATAN <strong>{{$objek_pajak->kecamatan_badan}}</strong><br>
                        KOTA <strong>{{$objek_pajak->kota_badan}}</strong>
                        </p><br>
                        <?php
                        }
                        ?>

                        <h4>Data PPAT</h4>
                        <p>
                            <strong>{{$querys->nama_ppat}}</strong><br>
                        </p>

                    </div>
                    <div class="col-md-6">
                        <h4>Data Objek Pajak</h4>
                        <table class="table">
                            <tr>
                                <th>Nomor Objek Pajak</th>
                                <th>{{$objek_pajak->nop_pbb}}</th>
                            </tr>
                            <tr>
                                <?php
                                $alamatop = $objek_pajak->alamat_op.', BLOK/NO. '.$objek_pajak->blok_no.', RT. '.$objek_pajak->rt.', RW. '.$objek_pajak->rw.', Kelurahan. '.$objek_pajak->kelurahan.', Kecamatan. '.$objek_pajak->kecamatan.', '.$objek_pajak->kota;
                                if (!empty($objek_pajak->rt && !empty($bphtbn->rw))) {
                                    $kdposop = !empty($objek_pajak->kd_pos) ? ' KODEPOS '.$objek_pajak->kd_pos : '';
                                    $alamatop = $mbayarpajak->bphtbn->alamat_op.' RT. '.$objek_pajak->rt.' RW. '.$objek_pajak->rw.$kdposop;
                                }
                                ?>
                                <th>Alamat Objek Pajak</th>
                                <td>{{$alamatop}}</td>
                            </tr>
                            <tr>
                                <th>Jenis Perolehan</th>
                                <td>{{$bphtb->jenisperolehan}}</td>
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
                                <th><h4>{{$mbayarpajak->kodebayar}}</h4></th>
                            </tr>
                            <tr>
                                <th>Nomor Virtual Account</th>
                                <th><h4>{{$history_va['noVa']}}</h4></th>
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
                                <th class="col-red" colspan="2"><h4>Kode Bayar ini hanya berlaku sampai dengan tanggal {{$minggu_depan}}</h4></th>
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
                            @if($mbayarpajak->carabayarid == 84)
                            <tr>
                                <th>Biaya Administrasi Bank</th>
                                <td>{{fnumber($adminFee)}}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                    <div class="col-md-12 text-right p-r-70">
                        Tanggal Buat Kode Bayar : {{$mbayarpajak->tglpermohonan}}
                        <h3>Total:</h3>
                        <h3>Rp. {{fnumber($mbayarpajak->dbayarpajak->pokok)}}</h3>
                        @if($mbayarpajak->carabayarid == 84)
                            <br>
                            <h3>Total Transfer Termasuk Biaya Administrasi Bank:</h3>
                            <h3>Rp. {{fnumber($mbayarpajak->dbayarpajak->pokok + $mbayarpajak->dbayarpajak->bunga + $mbayarpajak->dbayarpajak->denda + $mbayarpajak->dbayarpajak->sanksi + $adminFee)}}</h3>
                        @endif
                    </div>
                    <div class="col-md-12 font-11">
                        <h4>Cara Pembayaran</h4>
                        @if($mbayarpajak->carabayarid == 84)
                        @foreach($carabayar4 as $cara)
                        <b>{{$cara->deskripsi}}</b><br>
                        @endforeach
                        @foreach($petunjukbayarvirtual4 as $petunjuk)
                        {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                        @endforeach
                        <br>
                        @foreach($carabayar5 as $cara)
                        <b>{{$cara->deskripsi}}</b><br>
                        @endforeach
                        @foreach($petunjukbayarvirtual5 as $petunjuk)
                        {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                        @endforeach
                        <br>
                        @foreach($carabayar2 as $cara)
                        <b>{{$cara->deskripsi}}</b><br>
                        @endforeach
                        @foreach($petunjukbayarvirtual2 as $petunjuk)
                        {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                        @endforeach
                        <br>
                        @foreach($carabayar1 as $cara)
                        <b>{{$cara->deskripsi}}</b><br>
                        @endforeach
                        @foreach($petunjukbayarvirtual1 as $petunjuk)
                        {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                        @endforeach
                        <br>
                        @foreach($carabayar3 as $cara)
                        <b>{{$cara->deskripsi}}</b><br>
                        @endforeach
                        @foreach($petunjukbayarvirtual3 as $petunjuk)
                        {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                        @endforeach
                        <br>
                        @foreach($carabayar6 as $cara)
                        <b>{{$cara->deskripsi}}</b><br>
                        @endforeach
                        @foreach($petunjukbayarvirtual6 as $petunjuk)
                        {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                        @endforeach
                        <br>
                        @foreach($carabayar7 as $cara)
                        <b>{{$cara->deskripsi}}</b><br>
                        @endforeach
                        @foreach($petunjukbayarvirtual7 as $petunjuk)
                        {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                        @endforeach
                        <br>
                        @foreach($carabayar8 as $cara)
                        <b>{{$cara->deskripsi}}</b><br>
                        @endforeach
                        @foreach($petunjukbayarvirtual8 as $petunjuk)
                        {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                        @endforeach
                        @else
                        @foreach($mbayarpajak->carabayar->petunjukbayar as $petunjuk)
                        {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                        @endforeach
                        @endif
                    </div>
                    <div class="col-md-12">
                        <a href="{{url('ppat/pembayaran/bphtb/invoice_bphtb/'.$mbayarpajak->kode)}}" class="btn btn-danger">Cetak</a>
                        <a href="{{url('ppat/objekpajak/bphtb')}}" class="btn btn-primary pull-right">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
