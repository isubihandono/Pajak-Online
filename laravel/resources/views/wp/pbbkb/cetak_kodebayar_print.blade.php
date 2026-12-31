@extends('layouts.homebsb')

@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0">
            <h1 class="font-24">PBB-KB | Kode Bayar</h1>
        </div>
    </div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    Tagihan Pembayaran [{{$mbayarpajak->kode}}]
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
                            <strong>{{ $object->nama_wp }}</strong><br>
                            {{ $object->alamat_wp }} RT. {{ Auth::user()->rt }} RW. {{ Auth::user()->rw }} <br>
                            KELURAHAN <strong>{{ strtoupper(Auth::user()->kelurahan) }}</strong><br>
                            KECAMATAN <strong>{{ strtoupper(Auth::user()->kecamatan) }}</strong>
                        </p><br>
                    </div>
                    <div class="col-md-6">
                        <h4>Data Objek Pajak</h4>
                        <table class="table">
                            <tr>
                                <th>Nomor Objek Pajak</th>
                                <th>{{$object->nop}}</th>
                            </tr>
                            <tr>
                                <th>Masa Pajak</th>
                                <td>{{bulan($mbayarpajak->dbayarpajak->masapajak)}}</td>
                            </tr>
                            <tr>
                                <th>Tahun Pajak</th>
                                <td>{{$mbayarpajak->dbayarpajak->thnpajak}}</td>
                            </tr>
                            <tr>
                                <th>No Ketetapan</th>
                                <td>{{$mbayarpajak->kode}}</td>
                            </tr>
                            <tr>
                                <th>Alamat Objek Pajak</th>
                                <td>{{$object->alamat_op}}</td>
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
                                <td>{{fnumber($mbayarpajak->dbayarpajak->bunga)}}</td>
                            </tr>
                            <tr>
                                <th>Nilai Denda</th>
                                <td>{{fnumber($mbayarpajak->dbayarpajak->denda)}}</td>
                            </tr>
                            <tr>
                                <th>Nilai Sanksi</th>
                                <td>{{fnumber($mbayarpajak->dbayarpajak->sanksi)}}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-12 text-right p-r-70">
                        Tanggal Buat Kode Bayar : {{ $mbayarpajak->tglpermohonan }}
                        <h3>Total:</h3>
                        <h3>Rp.{{fnumber($mbayarpajak->dbayarpajak->pokok + $mbayarpajak->dbayarpajak->bunga + $mbayarpajak->dbayarpajak->denda + $mbayarpajak->dbayarpajak->sanksi)}}</h3>
                    </div>

                <div class="col-md-12">
                    <table class="table table-bordered table-striped table-hover" style="width: 80%; margin-left: 13%;">
                         <tr>
                             <th>Nomor</th>
                             <th>Ayat</th>
                             <th>Jenis Pajak<br>(PBB-KB)</th>
                             <th>Jumlah</th>
                         </tr>
                         @php
                             $jumlah = 0;
                         @endphp

                         {{-- @foreach ($mbayarpajak->sspd_pbbkb->dSSPD as $key => $jenis)
                             @php
                                $jumlah += $jenis->jumlah
                             @endphp
                             <tr>
                                 @if ($key == 0)
                                    <td>1</td>
                                    <td></td>
                                 @else
                                     <td></td>
                                     <td></td>
                                 @endif
                                 <td>{{$jenis->jenisSetoran->deskripsi}}</td>
                                 <td class="text-right">{{ fnumber($jenis->jumlah) }}</td>
                             </tr>
                         @endforeach --}}
                         <tr>
                             <td style="visibility: hidden;"></td>
                             <td style="visibility: hidden;"></td>
                             <td>Jumlah</td>
                             <td class="text-right">{{ fnumber($jumlah) }}</td>
                         </tr>
                     </table>
                 </div>

                    <div class="col-md-12 font-11">
                        <h4>Cara Pembayaran</h4>
                        @foreach($mbayarpajak->carabayar->petunjukbayar as $petunjuk)
                            {{$petunjuk->nomor}}. {!!$petunjuk->deskripsi!!}<br>
                        @endforeach
                    </div>

                    <div class="col-md-12">
                        <a href="{{ url('/wp/pbbkb/cetak_kodebayar_pdf/'.$mbayarpajak->kodebayar)}}" class="btn btn-primary pull-right" target="_blank" style="margin-left: 5px;">Cetak</a>
                        <a href="/wp/pbbkb" class="btn btn-danger pull-right">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
