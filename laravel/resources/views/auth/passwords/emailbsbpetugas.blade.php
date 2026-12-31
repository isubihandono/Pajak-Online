@extends('layouts.loginbsb')
@section('title', 'LUPA PASSWORD')
@section('content')
<div class="body">

    <!-- #END# With Captions -->
    <div class="col-lg-offset-4 col-md-offset-4 col-lg-4 col-md-4 col-sm-12 col-xs-12 m-t-15">
        @include('common.status')
        <div class="card" style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 30px;">
            <div>
                <div class="logo text-center p-t-15">
                    <img src="{{ asset('assets/LOGO BAPENDA-01.png') }}" height="80%" width="80%">
                </div>
            </div>
            <div class="body">
                <p class="text-center large mb-4 mb-lg-0 col-black">Lupa Password Petugas</p><br><br>
                {{ Form::open(['url'=>url('petugas/sendresetemail')]) }}
                    @csrf
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="material-icons">assignment_ind</i>
                        </span>
                        <div class="form-line{{ $errors->has('nik') ? ' error' : '' }}">
                            {{ Form::text('nik', old('nik'), ['class'=>'form-control', 'placeholder'=>'NIP', 'required'=>'required', 'autofocus', 'style'=>'background-color:transparent;']) }}
                        </div>
                        @if ($errors->has('nik'))
                            {{ Form::label('nik', $errors->first('nik'), ['id'=>'nik-error', 'class'=>'error']) }}
                        @endif
                    </div>
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="material-icons">email</i>
                        </span>
                        <div class="form-line{{ $errors->has('alamatemail') ? ' error' : '' }}">
                            {{ Form::text('alamatemail', old('alamatemail'), ['class'=>'form-control', 'placeholder'=>'Alamat Email', 'required'=>'required', 'autofocus', 'style'=>'background-color:transparent;']) }}
                        </div>
                        @if ($errors->has('alamatemail'))
                            {{ Form::label('alamatemail', $errors->first('alamatemail'), ['id'=>'alamatemail-error', 'class'=>'error']) }}
                        @endif
                    </div>
                    <div class="row m-b--20">
                        <div class="col-xs-12">
                            <button class="btn btn-block bg-green waves-effect" type="submit" style="border-radius: 10px;">Reset Password</button>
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

@endsection
