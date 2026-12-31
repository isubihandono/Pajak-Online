@extends('layouts.loginbsb')
@section('title', 'LOGIN')
@section('content')
<div class="body">
    <!-- #END# With Captions -->
    <div class="col-lg-offset-4 col-md-offset-4 col-lg-4 col-md-4 col-sm-12 col-xs-12 m-t-15">
        @include('common.status')
        <div class="card m-b-15" style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 20px;">
            <div>
                <div class="logo text-center p-t-10">
                    <img src="{{ asset('assets/LOGO BAPENDA-01.png') }}" height="80">
                </div>
            </div>
            <?php
                $ppat_active = $errors->has('alamatemail_ppat') ? 'active' : '';
                $wp_active = $errors->has('alamatemail_ppat') ? '' : 'active';
            ?>
            <div class="body p-t-0 p-b-0">
                <ul class="nav nav-tabs tab-col-blue text-center" role="tablist">
                    <li role="presentation" class="{{$wp_active}}" style="width: 50%;">
                        <a href="#home_with_icon_title" data-toggle="tab" style="background-color:transparent;">
                            Wajib Pajak
                        </a>
                    </li>
                    <li role="presentation" class="{{$ppat_active}}" style="width: 50%;">
                        <a href="#profile_with_icon_title" data-toggle="tab" style="background-color:transparent;">
                            PPAT
                        </a>
                    </li>
                </ul>
                <!-- Tab panes -->
                <div class="tab-content p-b-0 p-t-0">
                    <div role="tabpanel" class="tab-pane animated fadeIn {{$wp_active}}" id="home_with_icon_title">
                        <div class="row">
                            <div class="body">
                                {{ Form::open(['url'=>'login']) }}
                                    @csrf
                                    <div class="input-group m-b-10">
                                        <div class="form-line{{ $errors->has('alamatemail') ? ' error' : '' }}">
                                            {{ Form::email('alamatemail', old('alamatemail'), ['class'=>'form-control', 'placeholder'=>'contoh@email.com', 'required'=>'required', 'autofocus', 'style'=>'background-color:transparent;padding: 10px;']) }}
                                        </div>
                                        @if ($errors->has('alamatemail'))
                                            {{ Form::label('alamatemail', $errors->first('alamatemail'), ['id'=>'email-error', 'class'=>'error']) }}
                                        @endif
                                    </div>
                                    <div class="input-group m-b-10">
                                        <div class="form-line">
                                            {{ Form::password('password', ['class'=>'form-control', 'placeholder'=>'password', 'required'=>'required', 'style'=>'background-color:transparent;padding: 10px;']) }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xs-8 p-t-5">
                                            <input type="checkbox" name="rememberme" id="rememberme" class="filled-in chk-col-green">
                                            <label for="rememberme"><em>Ingatkan saya!</em></label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xs-6">
                                            <button class="btn btn-block bg-green waves-effect" type="submit" style="border-radius: 10px;">Masuk</button>
                                        </div>
                                        <div class="col-xs-6">
                                            <a href="{{ route('register') }}" class="btn btn-block bg-blue waves-effect" style="border-radius: 10px;">Daftar</a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <!--<div class="text-center col-xs-12 m-b-0">-->
                                        <div class="text-center col-xs-6">
                                            <a href="{{ route('password.request') }}"><em>Lupa Password</em></a>
                                        </div>
                                        <div class="text-center col-xs-6"> 
                                            <a href="/petunjuk_registrasi"><em>Petunjuk Registrasi</em></a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane animated fadeIn {{$ppat_active}}" id="profile_with_icon_title">
                        <div class="row">
                            <div class="body">
                                {{ Form::open(['url'=>'ppat/login']) }}
                                    @csrf
                                    <div class="input-group m-b-10">
                                        <div class="form-line{{ $errors->has('alamatemail_ppat') ? ' error' : '' }}">
                                            {{ Form::email('alamatemail_ppat', old('alamatemail_ppat'), ['class'=>'form-control', 'placeholder'=>'contoh@email.com', 'required'=>'required', 'autofocus', 'style'=>'background-color:transparent;padding: 10px;']) }}
                                        </div>
                                        @if ($errors->has('alamatemail_ppat'))
                                            {{ Form::label('alamatemail_ppat', $errors->first('alamatemail_ppat'), ['id'=>'email_ppat-error', 'class'=>'error']) }}
                                        @endif
                                    </div>
                                    <div class="input-group m-b-10">
                                        <div class="form-line">
                                            {{ Form::password('password', ['class'=>'form-control', 'placeholder'=>'password', 'required'=>'required', 'style'=>'background-color:transparent;padding: 10px;']) }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xs-8 p-t-5">
                                            <input type="checkbox" name="rememberme_ppat" id="rememberme_ppat" class="filled-in chk-col-green">
                                            <label for="rememberme_ppat"><em>Ingatkan Saya</em></label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xs-6">
                                            <button class="btn btn-block bg-green waves-effect" style="border-radius: 10px;" type="submit">Masuk</button>
                                        </div>

                                        <div class="col-xs-6">
                                            <a href="{{ route('register') }}" class="btn btn-block bg-blue waves-effect" style="border-radius: 10px;">Daftar</a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <!--<div class="text-center col-xs-12 m-b-0">-->
                                        <div class="text-center col-xs-6">
                                            <a href="{{ url('ppat/password/reset') }}"><em>Lupa Password</em></a>
                                        </div>
                                        <div class="text-center col-xs-6"> 
                                            <a href="/petunjuk_registrasi"><em>Petunjuk Registrasi</em></a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row" style="padding: 10px;border-top: 1px solid #cccccc;">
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
                            Jl. Abdul Muis No.66 Jakarta Pusat Jakarta 10110  <br /> Call Center 1500-177
                        </p>
                        <!--
                        <p class="text-muted small mb-4 mb-lg-0 col-black"> Sertifikat elektronik dijamin oleh<br>
                            <img src="{{asset('images/logo_bsre.png')}}" height="50">
                        </p>
                        -->
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
