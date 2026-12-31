@extends('layouts.multi')
@section('title', 'FAQ')

@push('style')
<link rel="stylesheet" href="{{ asset('ext/select2/css/select2.min.css') }}">
<style>
    .main-container {
        color: #64686d;
        letter-spacing: 0;
        line-height: 20px;
        padding: 15px 25px;
        display: block;
        background: #fff;
        border: 1px solid #BCC6D0;
        border-radius: 2px;
    }

    .main-container:hover {
        border-color: #45aed6;
        -webkit-box-shadow: 0 4px 14px 0 rgb(0 0 0 / 35%);
        -moz-box-shadow: 0 4px 14px 0 rgba(0,0,0,.35);
        box-shadow: 0 4px 14px 0 rgb(0 0 0 / 35%);
    }
    
    .select2-container .select2-selection--single {
        height: 40px
    }

    #services {
        padding-top: 40px !important
    }

    .col-centered{
        float: none;
        margin: 0 auto;
    }
</style>
@endpush

@section('content')
<header id="header">
    <nav id="main-menu" class="navbar navbar-default navbar-fixed-top" role="banner">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="{{url('/')}}"><img src="{{ asset('assets/LOGO BAPENDA-01.png') }}" alt="logo" height="80px"></a>
            </div>

            <div class="collapse navbar-collapse navbar-right">
                <ul class="nav navbar-nav">
                    <li class="scroll"><a href="{{url('/')}}">Utama</a></li>
                    <li class="scroll"><a href="#services">Alur Sistem</a></li>
                    <li class="scroll"><a href="#about">Peraturan</a></li>
                    <li class="scroll active"><a href="{{url('/faq')}}">Peraturan</a></li>
                </ul>
                <a class="btn btn-success" href="{{url('/esppt/informasi_sppt')}}">Informasi SPPT PBB</a>
                <a class="btn btn-danger" href="{{url('/esppt/input')}}">Daftar E-SPPT PBB</a>
            </div>
        </div>
        <!--/.container-->
    </nav>
    <!--/nav-->
</header>
<!--/header-->

<section id="services" style="padding-top: 60px">
    <div class="container">
        <div class="section-header">
            <!-- <div class="row">
                <div class="col-sm-12">
                    <h6 class="section-title text-center wow fadeInDown">How we can help you?</h6>
                </div>
                <div class="col-sm-12 text-center">
                    <input type="text" id="search" placeholder="Searh here ..." style="width: 50%">
                </div>
            </div> -->
        </div>
        <div class="row">
            <div class="col-sm-3">
                <div class="row">
                    <div class="col-sm-12" style="margin-bottom: 10px; border-bottom: 2px dashed #64686d;">
                        <h4>Lihat kategori lain</h4>
                        <a href="{{ url('faq') }}">Kembali ke FAQ</a>
                    </div>
                    @foreach($related as $category)
                        <div class="col-sm-12">
                            <a href="{{ url('ref-faq/'. $category->id) }}">{{ $category->nama }}</a>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-sm-9">
                <div class="row">
                    @foreach($data as $article)
                    <div class="col-sm-10 col-centered" style="margin-bottom: 15px;">
                        <a href="{{ url('faq/'.$article->id) }}">
                            <div class="main-container">
                                <div class="row">
                                    <div class="col-sm-12" style="margin-bottom: 10px; color: black; font-size: 1.5rem;">
                                        <b>{{ $article->judul }}</b>
                                    </div>
                                    <div class="col-sm-12">
                                        {{ substr(strip_tags($article->isi), 0, 100) }} {{ strlen($article->isi) > 90 ? '....' : '' }}
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!--/.row-->
    </div>
    <!--/.container-->
</section>
<!--/#services-->

<footer id="footer" style="background: url('{{ asset('assets/footer_bg.jpg') }}');
    background-position: center center;
    background-size: cover;
    background-repeat: no-repeat;">
    <div class="container">
        <div class="col-md-3 box-content">
            <img src="{{ asset('assets/bprd_logo_white.png') }}" height="105">
        </div>
        <div class="col-md-6 box-content">
                <p>
                    &copy; Badan Pendapatan Daerah<br>
                    Gedung Dinas Teknis Jl. Abdul Muis No.66<br>
                    Jakarta Pusat - Daerah Khusus Ibukota Jakarta 10110
                </p>
                <p>
                    Call Center : 1500-177
                </p>
        </div>
        <div class="col-md-3 box-content">
            <a href="https://www.facebook.com/Humaspajakjakarta" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fa fa-facebook-square"></i></a>
            <a href="https://www.instagram.com/humaspajakjakarta" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fa fa-instagram"></i></a>
            <a href="https://twitter.com/humaspajakjkt" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fa fa-twitter-square"></i></a>
        </div>
    </div>
</footer>
<!--/#footer-->
@endsection

@push('script')
<!-- Jquery Core Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery/jquery.min.js"></script>

<script src="{{ asset('ext/select2/js/select2.full.min.js') }}"></script>
<script>
    $('#search').select2({
        placeholder: "Search anything here ...",
        allowClear: true
    });
</script>
@endpush