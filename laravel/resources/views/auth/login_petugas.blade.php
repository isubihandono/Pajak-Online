@extends('layouts.loginbsb')
@section('title', 'LOGIN PETUGAS')
@section('content')   
<div class="body">
    
    <!-- #END# With Captions -->
    <div class="col-lg-offset-4 col-md-offset-4 col-lg-4 col-md-4 col-sm-12 col-xs-12 m-t-15">
        @include('common.status')
        <div class="card" style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 20px;">
            <div>
                <div class="logo text-center p-t-15">
                    <img src="{{ asset('assets/bg-po-new.jpg') }}" height="80">
                </div>
            </div>
            <div class="body">
                <p class="text-center large mb-4 mb-lg-0 col-black">LOGIN PETUGAS</p><br><br>
                {{ Form::open(['url'=>'petugas/login']) }}
                    @csrf
                    <div class="input-group">
                        
                        <div class="form-line{{ $errors->has('username') ? ' error' : '' }}">
                            {{ Form::text('username', old('username'), ['class'=>'form-control', 'placeholder'=>'NIP (Nomor Induk Pegawai)', 'required'=>'required', 'autofocus', 'style'=>'background-color:transparent;padding: 10px;']) }}
                        </div>
                        @if ($errors->has('username'))
                            {{ Form::label('username', $errors->first('username'), ['id'=>'username-error', 'class'=>'error']) }}
                        @endif
                    </div>
                    <div class="input-group">
                        
                        <div class="form-line{{ $errors->has('password') ? ' error' : '' }}">
                            {{ Form::password('password', ['class'=>'form-control', 'placeholder'=>'Password', 'required'=>'required', 'style'=>'background-color:transparent;padding: 10px;']) }}
                        </div>
                        @if ($errors->has('password'))
                            {{ Form::label('password', $errors->first('password'), ['id'=>'password-error', 'class'=>'error']) }}
                        @endif
                    </div>
                
                    <div class="row">
                        <div class="col-xs-8 p-t-5">
                            <input type="checkbox" name="rememberme" id="rememberme" class="filled-in chk-col-green">
                            <label for="rememberme"><em>Ingatkan Saya</em></label>
                        </div>
                    </div>
                    <div class="row">    
                        <div class="col-xs-12">
                            <button class="btn btn-block bg-green waves-effect" type="submit" style="border-radius: 10px;">Masuk</button>
                        </div>
                    </div>
                    <div class="row m-t-15 m-b--20">
                        <div class="text-center col-xs-12">
                            <a href="{{ url('petugas/password/reset') }}"><em>Lupa Password</em></a>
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
    
@endsection
