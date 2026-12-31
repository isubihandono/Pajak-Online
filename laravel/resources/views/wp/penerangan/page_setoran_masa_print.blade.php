@extends('layouts.homebsb')
@section('title', 'Pembayaran')

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    Faktur Pembayaran [{{$mbayarpajak_first->kode}}]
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
                            <strong>{{$penerangan->nama_wp}}</strong><br>
                            {{ $penerangan->alamat_wp }} RT. {{ Auth::user()->rt }} RW. {{ Auth::user()->rw }} <br>
                            KELURAHAN <strong>{{ strtoupper(Auth::user()->kelurahan) }}</strong><br>
                            KECAMATAN <strong>{{ strtoupper(Auth::user()->kecamatan) }}</strong>
                        </p><br>
                    </div>
                    <div class="col-md-6">
                        <h4>Data Objek Pajak</h4>
                        <table class="table">
                            <tr>
                                <th>Nomor Objek Pajak</th>
                                <th>{{$penerangan->nop}}</th>
                            </tr>
                            <tr>
                                <th> Masa Pajak </th>
                                <td>{{bulan($masapajak)}}</td>
                            </tr>
                            <tr>
                                <th>Tahun Pajak</th>
                                <td>{{$tahunpajak}}</td>
                            </tr>
                            <tr>
                                <th>Alamat Objek Pajak</th>
                                <td>{{$penerangan->alamat_op}}</td>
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
                                <th>{{$mbayarpajak_first->kodebayar}}</th>
                            </tr>
                            <tr>
                                <th>Kanal Pembayaran</th>
                                <td>{{$mbayarpajak_first->carabayar->parent->deskripsi}}</td>
                            </tr>
                            <tr>
                                <th>Nama Bank</th>
                                <td>{{$mbayarpajak_first->carabayar->deskripsi}}</td>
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
                                <th>{{fnumber($pokok)}}</th>
                            </tr>
                            <tr>
                                <th>Nilai Bunga</th>
                                <td>{{fnumber($bunga)}}</td>
                            </tr>
                            <tr>
                                <th>Nilai Denda</th>
                                <td>{{fnumber($denda)}}</td>
                            </tr>
                            <tr>
                                <th>Nilai Sanksi</th>
                                <td>{{fnumber($kenaikan)}}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-12 text-right p-r-70">
                        Tanggal Buat Kode Bayar : {{$mbayarpajak_first->tglpermohonan}}
                        <h3>Total:</h3>
                        <h3>Rp.{{fnumber($pokok + $bunga + $denda + $kenaikan)}}</h3>
                    </div>
                    <div class="col-md-12 font-11">
                        <h4>Cara Pembayaran</h4>
                        @foreach($mbayarpajak_first->carabayar->petunjukbayar as $petunjuk)
                        {{$petunjuk->nomor}}. {!!$petunjuk->deskripsi!!}<br>
                        @endforeach
                    </div>

                    <div class="col-md-12">
                        <a href="{{ url('/wp/penerangan/page_setoran_masa_print_to_pdf/'. $nop .'/'. $mbayarpajak_first->bayarpajakid .'/'. $jenissetoran->jenissetoranid .'/'. $masapajak .'/'.$tahunpajak .'/'. $pokok .'/'. $kenaikan .'/'. $bunga .'/'. $denda)}}" target="_blank" class="btn btn-primary pull-right" style="margin-left: 5px;">Cetak</a>
                        <a href="{{ url('/wp/penerangan')}}" class="btn btn-danger pull-right">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
