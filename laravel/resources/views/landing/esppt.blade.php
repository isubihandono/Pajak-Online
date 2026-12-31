@extends('layouts.multi')
@section('title', 'eSPPT')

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
                    <li class="scroll active"><a href="{{url('/')}}">Utama</a></li>
                    <li class="scroll"><a href="#services">Alur Sistem</a></li>
                    <li class="scroll"><a href="#pricing">Kanal Pembayaran</a></li>
                    <li class="scroll"><a href="#about">Peraturan</a></li>
                    <li class="scroll"><a href="{{url('/faq')}}">FAQ</a></li>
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

<!-- <section id="main-slider">
    <div class="owl-carousel">
        <div class="item" style="background-image: url('https://drive.google.com/uc?export=view&id=1yasEAc-38m2OKXS9aMRKTnLDY6jVNuH0');">
            <div class="slider-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="carousel-content">
                                <a href="{{url('register')}}">
                                <h2><span>Pajak</span>Online</h2>
                                <p>Mau ngurus pajak tapi ngga mau ribet?<br>Silahkan daftar secara online.</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <!--/.item-->
        <!-- <div class="item" style="background-image: url('https://jakarta.go.id/themes/jakgo-default/assets/images/bg/top.jpg?1511876315');">
            <div class="slider-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="carousel-content">
                            <a href="https://ebphtb.jakarta.go.id">
                            <h2><span>e-</span>BPHTB</h2>
                            <p>Validasi dan Bayar BPHTB bisa online loh sekarang, ga usah  ke kantor pajak lagi. <br>Layanan ini dapat digunakan oleh Wajib Pajak Perorangan/Badan maupun oleh PPAT (Pejabat Pembuat Akta Tanah)</p>
                            </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <!--/.item-->
        <!-- <div class="item" style="background-image: url('https://binamarga.jakarta.go.id/wp-content/uploads/2019/07/Senayan-Bina-Marga-DKI-Jakarta-6-1110x550.jpg');">
            <div class="slider-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="carousel-content">
                                <a href="https://pajakonline.jakarta.go.id/esppt">
                                <h2><span>e-</span>SPPT</h2>
                                <p>Dapatkan SPPT (Surat Pemberitahuan Pajak Terutang Pajak) PBB (Pajak Bumi Bangunan) bisa secara online, <br>tinggal isi datanya dan dapatkan e-SPPT nya.</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!--/.owl-carousel-->
<!-- </section> -->
<!--/#main-slider-->

<section id="services">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title text-center wow fadeInDown">Alur eSPPT PBB</h2>
        </div>

        <div class="row">
            <div class="features">
                <div class="col-md-3 col-sm-6 wow fadeInUp" data-wow-duration="300ms" data-wow-delay="0ms">
                    <div class="media service-box">
                        <div class="media-body">
                            <img src="{{asset('images/alur_bphtb/01.png')}}">
                            <p>Wajib Pajak membuka web eSPPT di <a href="https://pajakonline.jakarta.go.id/esppt">pajakonline.jakarta.go.id/esppt</a> dan klik tombol <b>Daftar e-SPPT PBB</b> yang terdapat pada pojok kanan atas halaman.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 wow fadeInUp" data-wow-duration="300ms" data-wow-delay="0ms">
                    <div class="media service-box">
                        <div class="media-body">
                            <img src="{{asset('images/alur_bphtb/02.png')}}">
                            <p>Wajib Pajak mengisikan data data diri, seperti: Nama, NIK, NPWP, Nomor HP, Alamat Email lalu data verifikasi seperti: NOP PBB-P2 serta Nama Wajib Pajak seperti tertera dalam SPPT.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 wow fadeInUp" data-wow-duration="300ms" data-wow-delay="0ms">
                    <div class="media service-box">
                        <div class="media-body">
                            <img src="{{asset('images/alur_bphtb/03.png')}}">
                            <p>Sistem akan melakukan pengecekkan data verifikasi. Jika verifikasi berhasil sistem akan mengirimkan link pengunduhan e-SPPT ke email dan secara otomatis akan terbuat user Pajak Online dengan email yang digunakan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 wow fadeInUp" data-wow-duration="300ms" data-wow-delay="0ms">
                    <div class="media service-box">
                        <div class="media-body">
                            <img src="{{asset('images/alur_bphtb/04.png')}}">
                            <p>Wajib Pajak membuka email untuk melakukan mendapatkan dokumen SPPT PBB dan dapat melakukan pembayaran dengan QRIS atau channel lainnya.</p>
                        </div>
                    </div>
                </div>
        </div>
        <!--/.row-->
    </div>
    <!--/.container-->
</section>
<!--/#services-->

<section id="features">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title text-center wow fadeInDown">Informasi SPPT PBB</h2>
            <p class="text-center wow fadeInDown">Surat Pemberitahuan Pajak Terutang - Pajak Bumi dan Bangunan Perdesaan dan Perkotaan</p>
        </div>
        <div class="row">
            <div class="col-sm-6 wow fadeInLeft">
                <img class="img-responsive" src="{{asset('images/bphtb_ilust.jpg')}}" alt="">
            </div>
            <div class="col-sm-6">
                <div class="media service-box wow fadeInRight">
                    <div class="media-body">
                        <p>Pajak Bumi dan Bangunan Perdesaan dan Perkotaan (PBB-P2) adalah salah satu jenis Pajak yang diselenggarakan pemungutannya oleh Badan Pendapatan Daerah. Objek Pajak PBB-P2 adalah Bumi dan/atau Bangunan yang dimiliki, dikuasai, dan/atau dimanfaatkan oleh orang pribadi atau Badan.</p>
                        <p>Dokumen E-SPPT PBB-P2 dapat anda peroleh melalui email anda dengan mendaftarkan data anda di Tombol Daftar di menu atas, sementara untuk mengetahui nilai tagihan SPPT PBB-P2 anda silakan klik tombol di bawah ini.</p> 
                        <p><center><a class="btn btn-success" href="{{url('/esppt/informasi_sppt')}}">Informasi Nilai SPPT PBB</a></center></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="pricing">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title text-center wow fadeInDown">Kanal Pembayaran</h2>
            <p class="text-center wow fadeInDown">Berikut adalah list kanal pembayaran yang dapat dilakukan di aplikasi Pajak Online.</p>
        </div>

        <div class="row"> 
            @foreach ($carabayar as $channel)
                @if (count($channel->child) > 0)
                    <div class="col-md-4">
                        <div class="wow zoomIn" data-wow-duration="400ms" data-wow-delay="0ms">
                            <ul class="pricing featured" style="min-height: 60rem">
                                <li class="plan-header">
                                    <div class="plan-name">
                                        {{ $channel->deskripsi }}
                                    </div>
                                </li>
                                @foreach ($channel->child as $child)
                                    <li>
                                        <i class="fa {{ $child->isaktif ? 'text-success fa-check-circle' : 'text-danger fa-times-circle' }}"></i> &nbsp;&nbsp;
                                        {{ $child->deskripsi }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
<!--/#pricing-->

<section id="about" style="background: url('{{asset('images/monas_bg.jpg')}}');
    background-position: left bottom;
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed;">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title text-center wow fadeInDown">Dasar Peraturan SPPT PBB</h2>
            <p class="text-center wow fadeInDown">Berikut adalah beberapa dasar aturan dari SPPT Pajak Bumu dan Bangunan</p>
        </div>
        <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
            <div class="panel panel-default">
                <div class="panel-heading" role="tab" id="headingOne">
                    <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            PERDA NO. 16 Tahun 2011
                        </a>
                    </h4>
                </div>
                <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                    <div class="panel-body">
                        Tentang Pajak Bumi dan Bangunan Perdesaan dan Perkotaan (<a href="http://bprd.jakarta.go.id/downloads/?did=265" target="_blank">lebih lanjut</a>)
                    </div>
                </div>
            </div>
            <div class="panel panel-default">
                <div class="panel-heading" role="tab" id="headingOne">
                    <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            PERGUB NO. 27 Tahun 2018
                        </a>
                    </h4>
                </div>
                <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                    <div class="panel-body">
                        Tentang Tata Cara Penerbitan Surat Ketetapan Pajak Daerah, Surat Ketetapan Kewajiban Pembayaran dan Surat Pemberitahuan Pajak Terutang yang Pajaknya Ditetapkan oleh Gubernur (<a href="http://bprd.jakarta.go.id/downloads/?did=265" target="_blank">lebih lanjut</a>)
                    </div>
                </div>
            </div>
            <br><br>
            <center>
                <a class="btn btn-primary btn-lg" href="http://bprd.jakarta.go.id/downloads/?category=12" target="_blank">Selengkapnya</a>
            </center>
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