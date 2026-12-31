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
    
    .select2-container .select2-selection--single {
        height: 40px
    }

    #services {
        padding-top: 25px !important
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
                    <li class="scroll active"><a href="{{ url('faq') }}">FAQ</a></li>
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
            <div class="row">
                <div class="col-sm-12">
                    <h2 class="text-center wow fadeInDown">How we can help you?</h2>
                </div>
                <div class="col-sm-12 text-center wow fadeInUp">
                    <select name="search" id="search" class="" style="width: 50%"></select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-3">
                <div class="row">
                    <div class="col-sm-12" style="margin-bottom: 10px; border-bottom: 2px dashed #64686d;">
                        <h4>Related Articles</h4>
                        <a href="{{ url('faq') }}">Kembali ke FAQ</a>
                    </div>
                    <ul>
                    @foreach($related as $article)
                        <li><a href="{{ url('faq/'. $article->id) }}">{{ $article->judul }}</a></li>
                    @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-sm-9">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="main-container">
                            <div class="row" style="margin-bottom: 2rem">
                                <div class="col-sm-12">
                                    <h1 style="color: #45aed6">{{ $data->judul }}</h1>    
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                {!! $data->isi !!}
                                </div>
                            </div>
                            <div class="row" style="margin-top: 20px">
                                <div class="col-sm-6">
                                    Artikel dibuat pada tanggal {{ date('d m Y', strtotime($data->tanggal_buat)) }}
                                </div>
                                @if($data->attachment_path)
                                <div class="col-sm-6 text-right">
                                    <a href="{{ route('get_file', ['file' => $data->attachment_path]) }}">Download File Terkait</a>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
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
    $('#search').on('change', function(evt) {
        let id = $(evt.currentTarget).val();
        window.location = "{{url('/faq/')}}/" + id;
    })

    $('#search').select2({
        placeholder: "Cari artikel lainnya?",
        allowClear: true,
        minimumInputLength: 3,
        ajax: {
            url: "{{ url('faq') }}",
            dataType: 'json',
            type: "POST",
            data: function (params) {
                return {
                    search: params.term,
                    QUERYNAME: 'CORPWEB_PROFILE',
                    _token: '{{ csrf_token() }}'
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                return {
                    results: data.map((mo) => {
                        return {
                            id: mo.id,
                            text: `${mo.judul}`
                        }
                    }),
                    pagination: {
                        more: (params.page * 30) < data.total_count
                    }
                };
            },
            cache: true
        },
    });
</script>
@endpush