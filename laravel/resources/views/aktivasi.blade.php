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
                <h1>{{$info['title']}}!</h1>
                <p>{{$info['message']}}</p>
                @if($info['status'] == 'success')
                <a href="{{url('login')}}" class="btn btn-lg btn-primary">Login</a>
                @else
                <a href="{{url('register')}}" class="btn btn-lg btn-primary">Registrasi</a>
                @endif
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
                        <a href="https://bapenda.jakarta.go.id/">bapenda.jakarta.go.id</a>
                    </li>
                </ul>
                <p class="text-muted small mb-4 mb-lg-0 col-black">&copy; Badan Pendapatan Daerah Gedung Dinas Teknis <br />
                    Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110  
                </p>
            </div>
        </div>
    </div>
@endsection
