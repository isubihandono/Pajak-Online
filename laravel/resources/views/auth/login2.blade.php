@extends('layouts.loginbsb2')
@section('title', 'LOGIN')
@section('content')
<div class="body">
    <div class="logo text-center p-t-35 p-b-30">
        <img src="{{asset('images/bprd_logo_white.png')}}" height="100">
    </div>
    <div class="col-lg-offset-4 col-md-offset-4 col-lg-4 col-md-4 col-sm-12 col-xs-12">
        <div id="box-login">
            @include('common.status')
            @include('common.errors')
            <div class="card m-b-15" style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 10px;">
                <?php
                    $ppat_active = $errors->has('alamatemail_ppat') ? 'active' : '';
                    $wp_active = $errors->has('alamatemail_ppat') ? '' : 'active';
                    $pln_active = $errors->has('alamatemail_ppat')  ? 'active' : '';
                ?>
                <div class="body p-t-0 p-b-0 p-l-0 p-r-0 m-b-50">
                    <ul class="nav nav-tabs tab-col-none text-center" role="tablist">
                        <li role="presentation" class="{{$wp_active}}" style="width: 44.33%; ">
                            <a href="#home_with_icon_title" data-toggle="tab" style="border-radius: 10px 0 0 0; padding-top: 5px !important;">
                                WAJIB PAJAK /<br>RETRIBUSI
                            </a>
                        </li>

                        <li role="presentation" class="{{$pln_active}}" style="width: 22.33%;">
                            <a href="#pln_with_icon_title" data-toggle="tab" style="border-radius: 0 0 0 0;">
                                PLN
                            </a>
                        </li>


                        <li role="presentation" class="{{$ppat_active}}" style="width: 33.33%;">
                            <a href="#profile_with_icon_title" data-toggle="tab" style="border-radius: 0 10px 0 0;">
                                PPAT
                            </a>
                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content p-b-0 p-t-15 p-l-15 p-r-15">
                        <div role="tabpanel" class="tab-pane animated fadeIn {{$wp_active}}" id="home_with_icon_title">
                            <div class="row">
                                <div class="body">
                                    {{ Form::open(['url'=>'login']) }}
                                        @csrf
                                        <div class="input-group m-b-10">
                                            <div class="form-line{{ $errors->has('alamatemail') ? ' error' : '' }}">
                                                {{ Form::email('alamatemail', old('alamatemail'), ['class'=>'form-control', 'placeholder'=>'contoh@email.com', 'required'=>'required', 'autofocus', 'style'=>'background-color:#EBEBEB;padding: 20px;border-radius: 10px 10px 0 0;']) }}
                                            </div>
                                            @if ($errors->has('alamatemail'))
                                                {{ Form::label('alamatemail', $errors->first('alamatemail'), ['id'=>'email-error', 'class'=>'error']) }}
                                            @endif
                                        </div>
                                        <div class="input-group m-b-10">
                                            <div class="form-line">
                                                {{ Form::password('password', ['class'=>'form-control', 'placeholder'=>'password', 'required'=>'required', 'style'=>'background-color:#EBEBEB;padding: 20px;border-radius: 10px 10px 0 0;']) }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-xs-8">
                                                {!! NoCaptcha::display() !!}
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
                                                <button class="btn btn-block bg-blue waves-effect" type="submit" style="border-radius: 5px;height: 45px;font-size: 16px;">MASUK</button>
                                            </div>
                                            <div class="col-xs-6">
                                                <a href="{{ route('register') }}" class="btn btn-block waves-effect" style="border-radius: 5px;height: 45px;font-size: 16px;border: solid 2px #2196F3; padding-top: 10px; color: #2196F3 !important;">DAFTAR</a>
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
                                        <div class="row">
                                            <div class="text-center col-xs-12">
                                                <a href="{{ route('activation') }}"><em>Aktivasi Akun Wajib Pajak</em></a>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- PLN -->
                        <div role="tabpanel" class="tab-pane animated fadeIn {{$pln_active}}" id="pln_with_icon_title">
                            <div class="row">
                                <div class="body">
                                    {{ Form::open(['url'=>'login']) }}
                                        @csrf
                                        <div class="input-group m-b-10">
                                            <div class="form-line{{ $errors->has('alamatemail') ? ' error' : '' }}">
                                                {{ Form::email('alamatemail', old('alamatemail'), ['class'=>'form-control', 'placeholder'=>'contoh@email.com', 'required'=>'required', 'autofocus', 'style'=>'background-color:#EBEBEB;padding: 20px;border-radius: 10px 10px 0 0;']) }}
                                            </div>
                                            @if ($errors->has('alamatemail'))
                                                {{ Form::label('alamatemail', $errors->first('alamatemail'), ['id'=>'email-error', 'class'=>'error']) }}
                                            @endif
                                        </div>
                                        <div class="input-group m-b-10">
                                            <div class="form-line">
                                                {{ Form::password('password', ['class'=>'form-control', 'placeholder'=>'password', 'required'=>'required', 'style'=>'background-color:#EBEBEB;padding: 20px;border-radius: 10px 10px 0 0;']) }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-xs-8">
                                                {!! NoCaptcha::display() !!}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-xs-8 p-t-5">
                                                <input type="checkbox" name="rememberme" id="rememberme" class="filled-in chk-col-green">
                                                <label for="rememberme"><em>Ingatkan saya!</em></label>
                                            </div>
                                        </div>
                                        <input type="hidden" name="pln" value="1">
                                        <div class="row">
                                            <div class="col-xs-6">
                                                <button class="btn btn-block bg-blue waves-effect" type="submit" style="border-radius: 5px;height: 45px;font-size: 16px;">MASUK</button>
                                            </div>
                                            <div class="col-xs-6">
                                                <a href="{{ route('register') }}" class="btn btn-block waves-effect" style="border-radius: 5px;height: 45px;font-size: 16px;border: solid 2px #2196F3; padding-top: 10px; color: #2196F3 !important;">DAFTAR</a>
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
                                        <div class="row">
                                            <div class="text-center col-xs-12">
                                                <a href="{{ route('activation') }}"><em>Aktivasi Akun Wajib Pajak</em></a>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- END PLN -->

                        <div role="tabpanel" class="tab-pane animated fadeIn {{$ppat_active}}" id="profile_with_icon_title">
                            <div class="row">
                                <div class="body">
                                    {{ Form::open(['url'=>'ppat/login']) }}
                                        @csrf
                                        <div class="input-group m-b-10">
                                            <div class="form-line{{ $errors->has('alamatemail_ppat') ? ' error' : '' }}">
                                                {{ Form::email('alamatemail_ppat', old('alamatemail_ppat'), ['class'=>'form-control', 'placeholder'=>'contoh@email.com', 'required'=>'required', 'autofocus', 'style'=>'background-color:#EBEBEB;padding: 20px;border-radius: 10px 10px 0 0;']) }}
                                            </div>
                                            @if ($errors->has('alamatemail_ppat'))
                                                {{ Form::label('alamatemail_ppat', $errors->first('alamatemail_ppat'), ['id'=>'email-error', 'class'=>'error']) }}
                                            @endif
                                        </div>
                                        <div class="input-group m-b-10">
                                            <div class="form-line">
                                                {{ Form::password('password', ['class'=>'form-control', 'placeholder'=>'password', 'required'=>'required', 'style'=>'background-color:#EBEBEB;padding: 20px;border-radius: 10px 10px 0 0;']) }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-xs-8">
                                                {!! NoCaptcha::display() !!}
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
                                                <button class="btn btn-block bg-blue waves-effect" type="submit" style="border-radius: 5px;height: 45px;font-size: 16px;">MASUK</button>
                                            </div>
                                            <div class="col-xs-6">
                                                <a href="{{ route('register') }}" class="btn btn-block waves-effect" style="border-radius: 5px;height: 45px;font-size: 16px;border: solid 2px #2196F3; padding-top: 10px; color: #2196F3 !important;">DAFTAR</a>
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
                                        <div class="row">
                                            <div class="text-center col-xs-12">
                                                <a href="{{ route('activation', ['type' => 'ppat']) }}"><em>Aktivasi Akun PPAT</em></a>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="clearfix"></div>
<div class="col-xs-12 p-t-20" id="footer-login">
    <div class="container text-center">
        <div class="col-md-3 p-t-15 font-28 hidden-sm hidden-xs">
            <i class="fas fa-phone col-green"></i> 1500-177
        </div>
        <div class="col-md-6 p-t-15 font-14">
            <p class="text-muted small mb-4 mb-lg-0 col-black">
                &copy; Badan Pendapatan Daerah<br>
                Gedung Dinas Teknis Jl. Abdul Muis No.66<br>
                Jakarta Pusat - Daerah Khusus Ibukota Jakarta 10110
            </p>
            <p class="text-muted small mb-4 mb-lg-0 col-black"> Sertifikat elektronik dijamin oleh<br>
                <img src="{{ asset('assets/logo_bsre.png') }}" height="50">
            </p>
        </div>
        <div class="col-md-3 p-t-15 font-28 hidden-sm hidden-xs">
            <a href="https://www.facebook.com/Humaspajakjakarta" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fab fa-facebook-square"></i></a>
            <a href="https://www.instagram.com/humaspajakjakarta" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fab fa-instagram"></i></a>
            <a href="https://twitter.com/humaspajakjkt" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fab fa-twitter-square"></i></a>
        </div>
    </div>
</div>
{!! NoCaptcha::renderJs() !!}
@endsection
@push('style')
<style type="text/css">
    body {
        position: relative;
        margin: 0;
        padding-bottom: 165px;
        min-height: 100vh;
    }
    #box-login {
        max-width: 400px;
        margin: 0 auto;
    }
    #footer-login {
        background: white;
        padding: 15px;
        font-size: 18px;
        line-height: 1;
        position: absolute;
        bottom: 0;
    }
</style>
@endpush
