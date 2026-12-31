@extends('layouts.homebsb')

@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0">
            <h1 class="font-24">{{ $title }} | Kode Bayar</h1>
        </div>
    </div>
@endsection

<style media="screen">
    #table-with-border tr td,
    #table-with-border tr th {
        border: 0.5px solid rgb(20, 20, 20);
    }

    #table-with-border tr th {
        text-align: center;
    }

    .without-border {
        border: none !important;
        border-right: 0.5px solid rgb(20, 20, 20) !important;
    }

    .border-left {
        border-left: 0.5px solid rgb(20, 20, 20) !important;
    }

</style>

@section('content')
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>
                        Tagihan Pembayaran [{{ $mbayarpajak->kode }}]
                    </h2>
                </div>
                <div class="body">
                    <div class="row clearfix">
                        <div class="col-md-6">
                            <img src="{{ asset('images/logo.png') }}" style="height:70px;" class="img-responsive">
                        </div>
                        <div class="col-md-6 text-right">
                            <h5 class="col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN
                                DAERAH</h5>
                            <p>Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</p>
                        </div>
                    </div>
                    <hr>
                    <div class="row clearfix">
                        <div class="col-md-6">
                            <h4>Data Wajib Pajak</h4>
                            <p>
                                <strong>{{ $object->nama_wp }}</strong><br>
                                {{ $object->alamat_wp }}
                            </p><br>
                            <h4>Data Wajib Pajak Online</h4>
                            @php $user = Auth::User() @endphp
                            <p>
                                <strong>{{ $user->nama }}</strong><br>
                                {{ $user->alamat }} RT. {{ $user->rt }} RW. {{ $user->rw }} <br>
                                KELURAHAN <strong>{{ strtoupper($user->kelurahan) }}</strong><br>
                                KECAMATAN <strong>{{ strtoupper($user->kecamatan) }}</strong>
                            </p><br>
                        </div>
                        <div class="col-md-6">
                            <h4>Data Objek Pajak</h4>
                            <table class="table">
                                <tr>
                                    <th>Nomor Objek Pajak</th>
                                    <th>{{ $object->nop }}</th>
                                </tr>
                                @if ($is_pln)
                                    <tr>
                                        <th width="145">NPWPD</th>
                                        <th>{{ $object->npwp }}</th>
                                    </tr>
                                @endif
                                @if ($mbayarpajak->dbayarpajak->masapajak > 0)
                                    <tr>
                                        <th>Masa Pajak</th>
                                        <td>{{ bulan($mbayarpajak->dbayarpajak->masapajak) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tahun Pajak</th>
                                        <td>{{ $mbayarpajak->dbayarpajak->thnpajak }}</td>
                                    </tr>
                                @endif
                                @if ($mbayarpajak->pembayaransp2d->jenissetoran != 'SETORAN MASA')
                                    <tr>
                                        <th>No Ketetapan</th>
                                        <td>{{ $mbayarpajak->kode }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <th>Nama Objek Pajak</th>
                                    <th>{{ $object->nama_op }}</th>
                                </tr>
                                <tr>
                                    <th>Alamat Objek Pajak</th>
                                    <td>{{ $object->alamat_op }}</td>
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
                                    <th>{{ $mbayarpajak->kodebayar }}</th>
                                </tr>
                                <tr>
                                    <th>Nomor Virtual Account</th>
                                    <th>{{ $history_va['noVa'] }}</th>
                                </tr>
                                <tr>
                                    <th>Kanal Pembayaran</th>
                                    <td>{{ $mbayarpajak->carabayar->parent->deskripsi }}</td>
                                </tr>
                                <tr>
                                    <th>Nama Bank</th>
                                    <td>{{ $mbayarpajak->carabayar->deskripsi }}</td>
                                </tr>
                                <tr>
                                    <th class="col-red" colspan="2">Kode Bayar ini hanya berlaku selama 14 Hari
                                        terhitung sejak tanggal Kode Bayar dibuat</th>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table">
                                <tr>
                                    <th>Nilai Pokok</th>
                                    <th>{{ fnumber($mbayarpajak->dbayarpajak->pokok) }}</th>
                                </tr>
                                <tr>
                                    <th>Nilai Bunga</th>
                                    <td>{{ fnumber($mbayarpajak->dbayarpajak->bunga) }}</td>
                                </tr>
                                <tr>
                                    <th>Nilai Denda</th>
                                    <td>{{ fnumber($mbayarpajak->dbayarpajak->denda) }}</td>
                                </tr>
                                <tr>
                                    <th>Nilai Sanksi</th>
                                    <td>{{ fnumber($mbayarpajak->dbayarpajak->sanksi) }}</td>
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
                            Tanggal Buat Kode Bayar : {{ $mbayarpajak->tglpermohonan }}
                            <h3>Total:</h3>
                            <h3>Rp.{{ fnumber($mbayarpajak->dbayarpajak->pokok +$mbayarpajak->dbayarpajak->bunga +$mbayarpajak->dbayarpajak->denda +$mbayarpajak->dbayarpajak->sanksi) }}
                            </h3>
                            @if($mbayarpajak->carabayarid == 84)
                                <br>
                                <h3>Total Transfer Termasuk Biaya Administrasi Bank:</h3>
                                <h3>Rp. {{fnumber($mbayarpajak->dbayarpajak->pokok + $mbayarpajak->dbayarpajak->bunga + $mbayarpajak->dbayarpajak->denda + $mbayarpajak->dbayarpajak->sanksi + $adminFee)}}</h3>
                            @endif
                        </div>

                        @if (request()->segment(2) == 'pbbkb')
                            @if ($check_jenis_setoran->jenissetoran == 'SETORAN MASA')
                                <table id="table-with-border" class="table table-bordered table-striped table-hover">
                                    <tr>
                                        <th>Nomor</th>
                                        <th>Ayat</th>
                                        <th>Jenis Pajak<br>(PBB-KB)</th>
                                        <th>Jumlah</th>
                                    </tr>
                                    @php
                                        $jumlah = 0;
                                    @endphp
                                    @foreach ($mbayarpajak->sspd_pbbkb->dSSPD as $key => $jenis)
                                        @php
                                            $jumlah += $jenis->jumlah;
                                        @endphp
                                        <tr>
                                            @if ($key == 0)
                                                <td class="without-border border-left text-center">1</td>
                                                <td class="without-border"></td>
                                            @else
                                                <td class="without-border border-left"></td>
                                                <td class="without-border"></td>
                                            @endif
                                            <td class="without-border">{{ $jenis->jenisSetoran->deskripsi }}</td>
                                            <td class="without-border">{{ fnumber($jenis->jumlah) }}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td style="visibility: hidden;"></td>
                                        <td style="visibility: hidden;"></td>
                                        <td>Jumlah</td>
                                        <td class="text-right">{{ fnumber($jumlah) }}</td>
                                    </tr>
                                </table>
                            @endif
                        @endif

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
                            @foreach ($mbayarpajak->carabayar->petunjukbayar as $petunjuk)
                                {{ $petunjuk->nomor }}. {!! $petunjuk->deskripsi !!}<br>
                            @endforeach
                            @endif
                        </div>

                        <div class="col-md-12">
                            <a href="{{ url('/wp/' . $slug . '/cetak_kodebayar_pdf/' . $mbayarpajak->kodebayar) }}"
                                class="btn btn-primary pull-right" target="_blank" style="margin-left: 5px;">Cetak</a>
                            <a href="/wp/{{ $slug }}" class="btn btn-danger pull-right">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
