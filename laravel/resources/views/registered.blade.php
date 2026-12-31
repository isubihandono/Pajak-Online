@extends('layouts.loginbsb')
@section('title', 'User Teregistrasi')
@section('content')   
<div class="body">
    <div class="header">
        <div class="logo text-center p-t-15">
            <img src="{{asset('images/logo.png')}}" height="80"><!-- 
            <a href="javascript:void(0);" class="col-red">Pajak<b class="col-green">Online</b></a>
            <small class="col-white">Badan Pajak dan Retribusi Daerah - DKI Jakarta</small> -->
        </div>
    </div>
    <br />
    <!-- #END# With Captions -->
    <div class="col-lg-offset-2 col-md-offset-2 col-lg-8 col-md-8 col-sm-12 col-xs-12">
        <div class="card" style="background-color: rgba(255, 255, 255, 0.7)">
            <div class="body text-center">
                <h4>Terima kasih Anda sudah melakukan Registrasi User di Pajak Online DKI Jakarta.</h4>
                <br /><br />
                <h6>
                    Nama User : {{$user->nama}} <br />
                    NIK/NPWP : {{$user->nik_npwp_nokehakiman}} <br />
                    Email : {{$user->alamatemail}} <br />
                </h6>
                <br /><br />
                <h5>Silakan cek Email Anda untuk melakukan Aktifasi akun.</h5>
                <a class="btn btn-warning" href="{{ url('/') }}">Kembali</a>
            </div>
        </div>
    </div>
    <div class="col-lg-offset-2 col-md-offset-2 col-lg-8 col-md-8 col-sm-12 col-xs-12">
        <div class="card text-center p-15" style="background-color: rgba(255, 255, 255, 0.7)">
            <div class="body">
                <ul class="list-inline mb-2">
                    <li class="list-inline-item">
                        <a href="https://jakarta.go.id/">jakarta.go.id</a>
                    </li>
                    <li class="list-inline-item">&sdot;</li>
                    <li class="list-inline-item">
                        <a href="http://bprd.jakarta.go.id/">bprd.jakarta.go.id</a>
                    </li>
                </ul>
                <p class="text-muted small mb-4 mb-lg-0 col-black">&copy; Badan Pendapatan Daerah Gedung Dinas Teknis <br />
                    Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110  
                </p>
            </div>
        </div>
    </div>
@endsection
