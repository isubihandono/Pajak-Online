@extends('layouts.loginbsb')
@section('title', 'User Teregistrasi')
@section('content')
<div class="body">
    <div class="header">
        <div class="logo text-center p-t-15">
            <img src="{{asset('images/bprd_logo_white.png')}}" height="80">
        </div>
    </div>
    <br />
    <!-- #END# With Captions -->
    <div class="col-lg-offset-2 col-md-offset-2 col-lg-8 col-md-8 col-sm-12 col-xs-12">
        <div class="card" style="background-color: rgba(255, 255, 255, 0.7)">
            <div class="body text-center">
                <h4>Terima kasih Anda sudah melakukan Registrasi E-SPPT di Pajak Online DKI Jakarta.</h4>
                <br /><br />
                <h4>
                    Mohon menunggu verifikasi sistem untuk data yang telah anda input. <br />
                </h4>
                <br /><br />
                <h5>Pendaftaran ESPPT Anda berhasil. Silahkan login ke akun pajakonline Anda untuk mengunduh ESPPT NOP PBB-P2 yang didaftarkan. Pilih menu PBB – History Unduhan – Pilih ESPPT yang akan di download</h5>
                <a class="btn btn-warning" href="{{ url('/esppt') }}">Kembali</a>
            </div>
        </div>
    </div>
    <div class="col-lg-offset-2 col-md-offset-2 col-lg-8 col-md-8 col-sm-12 col-xs-12">
        <div class="card text-center p-15" style="background-color: rgba(255, 255, 255, 0.7)">
            <div class="body">
                <ul class="list-inline mb-2">
                    <li class="list-inline-item">
                        <a href="https://pajakonline.jakarta.go.id/esppt">pajakonline.jakarta.go.id/esppt</a>
                    </li>
                    <li class="list-inline-item">&sdot;</li>
                </ul>
                <p class="text-muted small mb-4 mb-lg-0 col-black">&copy; Badan Pendapatan Daerah Gedung Dinas Teknis <br />
                    Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110
                </p>
            </div>
        </div>
    </div>
@endsection
