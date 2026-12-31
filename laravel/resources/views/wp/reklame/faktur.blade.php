@extends('layouts.homebsb')
@section('title', 'Pembayaran')

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    Tagian Pembayaran [{{$mbayarpajak->kodebayar}}]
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
                            <strong>{{ $dataWp->pemilik }}</strong><br>
                            {{ $dataWp->alamat_pemilik }}<br>
                             RT. {{ Auth::user()->rt }} RW. {{ Auth::user()->rw }} <br>
                            KELURAHAN <strong>{{ strtoupper(Auth::user()->kelurahan) }}</strong><br>
                            KECAMATAN <strong>{{ strtoupper(Auth::user()->kecamatan) }}</strong>
                        </p><br>
                    </div>
                    <div class="col-md-6">
                        <h4>Data Objek Pajak</h4>
                        <table class="table">
                            <tr>
                                <th>Nomor Objek Pajak Daerah</th>
                                <th>{{ $dataWp->nopd }}</th>
                            </tr>
                            <tr>
                                <th>Alamat Objek Pajak</th>
                                <td>{{ $dataWp->alamat_pasang }}</td>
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
                                <th>Nomor Virtual Account</th>
                                <th>{{$history_va['noVa']}}</th>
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
                                <th>{{fnumber($dbayarpajak->pokok)}}</th>
                            </tr>
                            <tr>
                                <th>Nilai Bunga</th>
                                <th>{{fnumber($dbayarpajak->bunga)}}</th>
                            </tr>
                            <tr>
                                <th>Nilai Denda</th>
                                <th>{{fnumber($dbayarpajak->denda)}}</th>
                            </tr>
                            @if($mbayarpajak->carabayarid == 84)
                            <tr>
                                <th>Biaya Administrasi Bank</th>
                                <th>{{fnumber($adminFee)}}</th>
                            </tr>
                            @endif
                        </table>
                    </div>
                    <div class="col-md-12 text-right p-r-70">
                        Tanggal Buat Kode Bayar : {{$mbayarpajak->tglpermohonan}}
                        <h3>Total: {{fnumber($dbayarpajak->nilai)}}</h3>
                        <h3>Rp. {{fnumber($dbayarpajak->nilai)}}</h3>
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
                        {!!$petunjuk->nomor!!}. {!!$petunjuk->deskripsi!!}<br>
                        @endforeach
                        @endif
                    </div>
                    <div class="col-md-12">
                        <a target="_blank" href="{{ url('/wp/reklame/cetak/invoice/'.$dataWp->nomorpenetapan.'/'.$mbayarpajak->kodebayar.'')}}" class="btn btn-primary pull-right" style="margin-left: 5px;">Cetak</a>
                        <a href="{{ redirect()->back()->getTargetUrl() }}"class="btn btn-danger pull-right">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
