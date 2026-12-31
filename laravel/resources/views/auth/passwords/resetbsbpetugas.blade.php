@extends('layouts.loginbsb')
@section('title', 'RESET PASSWORD')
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
    <div class="col-lg-offset-4 col-md-offset-4 col-lg-4 col-md-4 col-sm-12 col-xs-12 m-t-15">
        @include('common.status')
        <div class="card" style="background-color: rgba(255, 255, 255, 0.7)">
            <div class="body">
                <b class="col-black">Form Reset Password Petugas</b><br><br>
                {{ Form::open(['method'=>'post', 'id'=>'reset']) }}
                    @csrf
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="material-icons">lock</i>
                        </span>
                        <div class="form-line{{ $errors->has('password') ? ' error' : '' }}">
                            {{ Form::password('password', ['class'=>'form-control', 'placeholder'=>'Password Baru', 'required'=>'required', 'style'=>'background-color:transparent;']) }}
                        </div>
                        @if ($errors->has('password'))
                            {{ Form::label('password', $errors->first('password'), ['id'=>'password-error', 'class'=>'error']) }}
                        @endif
                    </div>
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="material-icons">lock</i>
                        </span>
                        <div class="form-line">
                            {{ Form::password('password_confirmation', ['class'=>'form-control', 'placeholder'=>'Konfirmasi Password Baru', 'required'=>'required', 'style'=>'background-color:transparent;']) }}
                        </div>
                    </div>
                    <div class="row m-b--20">
                        <div class="col-xs-8">
                            <a href="{{url('petugas/login')}}">Login</a>
                        </div>
                        <div class="col-xs-4">
                            <button class="btn btn-block bg-green waves-effect" type="submit">RESET</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-offset-4 col-md-offset-4 col-lg-4 col-md-4 col-sm-12 col-xs-12">
        <div class="card text-center p-15" style="background-color: rgba(255, 255, 255, 0.7)">
            <div class="body">
                <ul class="list-inline mb-2">
                    <li class="list-inline-item">
                        <a href="https://jakarta.go.id/">jakarta.go.id</a>
                    </li>
                    <li class="list-inline-item">&sdot;</li>
                    <li class="list-inline-item">
                        <a href="http://bapenda.jakarta.go.id/">bapenda.jakarta.go.id</a>
                    </li>
                </ul>
                <p class="text-muted small mb-4 mb-lg-0 col-black">&copy; Badan Pendapatan Daerah Gedung Dinas Teknis <br />
                    Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110  
                </p>
            </div>
        </div>
    </div>
@endsection
@push('script')
<script type="text/javascript">
    $(function () {
        $('#reset').validate({
            rules: {
                'password_confirmation': {
                    equalTo: '[name="password"]'
                }
            },
            highlight: function (input) {
                $(input).parents('.form-line').addClass('error');
            },
            unhighlight: function (input) {
                $(input).parents('.form-line').removeClass('error');
            },
            errorPlacement: function (error, element) {
                $(element).parents('.input-group').append(error);
                $(element).parents('.form-group').append(error);
            }
        });
    });
</script>
@endpush