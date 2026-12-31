@extends('layouts.loginbsb')
@section('title', 'LUPA PASSWORD')
@section('content')   
<div class="body">
    <br />
    <!-- #END# With Captions -->
    <div class="col-lg-offset-4 col-md-offset-4 col-lg-4 col-md-4 col-sm-12 col-xs-12 m-t-15">
        @include('common.errors')
        <div class="card" style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 30px;">
            <div>
                <div class="logo text-center p-t-15">
                    <img src="{{ asset('assets/LOGO BAPENDA-01.png') }}" height="80%" width="80%"><!-- 
                    <a href="javascript:void(0);" class="col-red">Pajak<b class="col-green">Online</b></a>
                    <small class="col-white">Badan Pajak dan Retribusi Daerah - DKI Jakarta</small> -->
                </div>
            </div>
            <div class="body">
                <p class="text-center large mb-4 mb-lg-0 col-black">Aktivasi Akun</p><br><br>
                <form action="{{ url('/activation') }}" method="post">
                    @csrf
                    <div class="input-group" style="margin-bottom: 0;">
                        <span class="input-group-addon">
                            <i class="material-icons">lock</i>
                        </span>
                        <div class="form-line{{ $errors->has('niknpwp') ? ' error' : '' }}">
                            <input type="text" class="form-control" value="{{ old('niknpwp') }}" placeholder="NIK / NPWP Saat mendaftar" required style="background-color: transparent" name="niknpwp" maxlength="16">
                        </div>
                        @if ($errors->has('niknpwp'))
                            {{ Form::label('niknpwp', $errors->first('niknpwp'), ['id'=>'niknpwp-error', 'class'=>'error']) }}
                        @endif
                    </div>
                    <div class="input-group">
                        <label style="font-size:smaller; color:red; margin-bottom: 0">Gunakan NIK jika pendaftaran pribadi</label> <br>
                        <label style="font-size:smaller; color:red; margin-bottom: 0">Gunakan NPWP jika pendaftaran badan usaha</label>
                    </div>
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="material-icons">email</i>
                        </span>
                        <div class="form-line{{ $errors->has('alamat_email') ? ' error' : '' }}">
                            <input type="text" class="form-control" value="{{ old('alamat_email') }}" placeholder="Alamat Email" required autofocus style="background-color: transparent" name="alamat_email" maxlength="50">
                        </div>
                        @if ($errors->has('alamat_email'))
                            {{ Form::label('alamat_email', $errors->first('alamat_email'), ['id'=>'alamat_email-error', 'class'=>'error']) }}
                        @endif
                    </div>
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="material-icons">lock</i>
                        </span>
                        <div class="form-line{{ $errors->has('password') ? ' error' : '' }}">
                            <input name="password" type="password" class="form-control" value="" placeholder="Password" required style="background-color: transparent">
                        </div>
                        @if ($errors->has('password'))
                            {{ Form::label('password', $errors->first('password'), ['id'=>'password-error', 'class'=>'error']) }}
                        @endif
                    </div>
                    
                    <div class="row">
                        <div class="col-xs-8">
                            {!! NoCaptcha::display() !!}
                        </div>
                    </div>
                    <input type="hidden" name="type" value="{{ $type }}">
                    <div class="row m-b--20">
                        <div class="col-xs-12">
                            <button class="btn btn-block bg-green waves-effect" type="submit" style="border-radius: 10px;">Aktivasi Akun</button>
                        </div>
                        <div class="text-center col-xs-12">
                            <a href="{{url('/login')}}"><em>Kembali ke Halaman Login</em></a>
                        </div>
                    </div>
                </form>
            </div>
            <div class="row" style="padding: 10px;">
                <div class="text-center p-t-15">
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
                        Jl. Abdul Muis No.66 Jakarta 10110  <br /> Call Center - 1500-177
                    </p>
                </div>
            </div>   
        </div>
    </div>
    {!! NoCaptcha::renderJs() !!}
@endsection
