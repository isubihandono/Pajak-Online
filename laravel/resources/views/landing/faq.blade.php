@extends('layouts.multi')
@section('title', 'FAQ')

@push('style')
<style>
    .faq-box {
        color: #64686d;
        letter-spacing: 0;
        line-height: 20px;
        padding: 15px 18px;
        display: block;
        background: #fff;
        border: 1px solid #BCC6D0;
        border-radius: 2px;
        min-height: 100px;
    }

    .faq-box:hover {
        border-color: #45aed6;
        -webkit-box-shadow: 0 4px 14px 0 rgb(0 0 0 / 35%);
        -moz-box-shadow: 0 4px 14px 0 rgba(0,0,0,.35);
        box-shadow: 0 4px 14px 0 rgb(0 0 0 / 35%);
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
                    <li class="scroll active"><a href="{{url('/faq')}}">FAQ</a></li>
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
                            <!-- <img src="{{asset('images/alur_bphtb/01.png')}}"> -->
                            <!-- <img src="{{asset('images/alur_bphtb/02.png')}}"> -->
                            <!-- <img src="{{asset('images/alur_bphtb/03.png')}}"> -->
                            <!-- <img src="{{asset('images/alur_bphtb/04.png')}}"> -->


<section id="services" style="padding-top: 60px">
    <div class="container">
        <div class="section-header">
            <h6 class="section-title text-center wow fadeInDown">Frequently Read Articles</h6>
        </div>

        <div class="row">
            <div class="features">
                @foreach($fra as $article)
                <div class="col-md-3 col-sm-6 wow fadeInUp" style="margin-top: 10px" data-wow-duration="300ms" data-wow-delay="0ms">
                    <a href="{{ url('faq/'.$article->id) }}">
                        <div class="faq-box">
                            <div class="media-body">
                                {{ substr($article->judul, 0, 90) }} {{ strlen($article->judul) > 90 ? '....' : '' }}
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        <!--/.row-->
    </div>
    <!--/.container-->
</section>
<!--/#services-->

<section id="about" style="background: url('{{asset('images/monas_bg.jpg')}}');
    background-position: left bottom;
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed;">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title text-center wow fadeInDown">Browse All Categories</h2>
        </div>
        <div class="row">
            <div class="features">
                @foreach($refFaq as $index => $ref)
                <?php if($index == 10) break; ?>
                <div class="col-md-4 col-sm-6 wow fadeInUp" style="margin-top: 12px" data-wow-duration="300ms" data-wow-delay="0ms">
                    <div class="faq-box">
                        <div class="media-body">
                            <div class="row">
                                <div class="col-sm-12 text-center" style="margin-top: 12px">
                                    <img src="{{ route('get_file', ['file' => $ref->icon]) }}">
                                </div>
                                <div class="col-sm-12 text-center" style="margin-top: 2.5rem">
                                    {{ $ref->nama }}
                                </div>
                                <div class="col-sm-12 text-center" style="margin-top: 1rem">
                                    <a href="{{ url('ref-faq/'.$ref->id) }}">
                                        <button class="btn btn-primary">Lihat Artikel</button>                                    
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
<!--/#about-->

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

@endpush