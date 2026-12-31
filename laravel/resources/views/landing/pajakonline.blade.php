@extends('layouts.multi')
@section('title', 'Pajak Online')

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

            <div class="collapse navbar-collapse navbar-right" >
                <ul class="nav navbar-nav">
                    <li class="scroll active"><a href="#home">Utama</a></li>
                    <li class="scroll"><a href="#features">Tentang Bapenda</a></li>
                    <li class="scroll"><a href="#services">Alur Sistem</a></li>
                    <li class="scroll"><a href="#work-process">Jenis Pelayanan</a></li>
                    <li class="scroll"><a href="#pricing">Kanal Pembayaran</a></li>
                    <li class="scroll"><a href="{{url('/esppt')}}">e-SPPT</a></li>
                    <li class="scroll"><a href="{{url('/faq')}}">FAQ</a></li>
                    <li class="scroll"><a href="https://bapenda.jakarta.go.id/manual" target="_blank">Buku Manual</a></li>

                </ul>
                <a class="btn btn-primary-outline" href="{{url('login')}}">Masuk</a>
                <a class="btn btn-primary" href="{{url('register')}}">Daftar</a>
            </div>

        </div>
        <!--/.container-->
    </nav>
    <!--/nav-->
</header>
<!--/header-->

<section id="main-slider">
    <div class="owl-carousel">
        <div class="item" style="background-image: url('{{ asset('assets/CAROUSEL pajakonline coloring1.jpg') }}');">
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
        </div>
        <!--/.item-->
        <div class="item" style="background-image: url('{{ asset('assets/CAROUSEL eSPPT coloring1.jpg') }}');">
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
        </div>
        <!--/.item-->
        <div class="item" style="background-image: url('{{ asset('assets/CAROUSEL eBPHTB fix2.jpg') }}');">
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
    </div>
    <!--/.owl-carousel-->
</section>
<!--/#main-slider-->

<section id="features" style="background-image: url('{{asset('assets/bg_about_us.jpg')}}');
    background-position: center center;
    background-size: cover;
    background-repeat: no-repeat;">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <div class="section-header">
                    <h2 class="section-title text-center wow fadeInDown">Tentang Kami</h2>
                </div>
                <div class="media service-box wow fadeInRight">
                    <div class="media-body">
                        <p>Badan Pendapatan Daerah merupakan Satuan Perangkat Kerja Daerah (SKPD) Pemerintah Provinsi DKI Jakarta yang bertugas dalam melakukan pemungutan, penagihan dan pengawasan pajak dan retribusi pada pemerintah Provinsi DKI Jakarta. BPRD memiliki visi memberikan pelayanan yang profesional dalam optimalisasi penerimaan pajak dan retribusi daerah.</p>
                        <p class="wow fadeInUp" data-wow-duration="300ms" data-wow-delay="200ms"><a class="btn btn-danger btn-lg" href="http://bprd.jakarta.go.id/visi-dan-misi-dpp/" target="_blank">Visi & Misi</a></p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 wow fadeInLeft hidden-xs">
                <img class="img-responsive img-bordered" src="{{ asset('/assets/transaction.jpg') }}" alt="">
            </div>
        </div>
    </div>
</section>

<section id="services">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title text-center wow fadeInDown">Alur Proses Pajak Online</h2>
        </div>

        <div class="row">
            <div class="features">
                <div class="col-md-4 col-sm-6 wow fadeInUp" data-wow-duration="300ms" data-wow-delay="0ms">
                    <div class="media service-box">
                        <div class="media-body">
                            <img src="{{ asset('assets/01.png') }}">
                            <p>Wajib Pajak Registrasi ke <a href="https://pajakonline.jakarta.go.id/login">pajakonline.jakarta.go.id</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 wow fadeInUp" data-wow-duration="300ms" data-wow-delay="0ms">
                    <div class="media service-box">
                        <div class="media-body">
                            <img src="{{ asset('assets/02.png') }}">
                            <p>Registrasi menggunakan NIK (Pribadi) atau NPWP Pusat (Badan Usaha)</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 wow fadeInUp" data-wow-duration="300ms" data-wow-delay="0ms">
                    <div class="media service-box">
                        <div class="media-body">
                            <img src="{{ asset('assets/03.png') }}">
                            <p>Jika berhasil maka wajib pajak akan mendapatkan email aktivasi untuk  melakukan aktivasi</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 wow fadeInUp" data-wow-duration="300ms" data-wow-delay="0ms">
                    <div class="media service-box">
                        <div class="media-body">
                            <img src="{{ asset('assets/04.png') }}">
                            <p>Jika sudah melakukan aktivasi maka wajib pajak lakukan login untuk memanfaat fasilitas layanan yang ada di pajak online</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 wow fadeInUp" data-wow-duration="300ms" data-wow-delay="0ms">
                    <div class="media service-box">
                        <div class="media-body">
                            <img src="{{ asset('assets/05.png') }}">
                            <p>Objek pajak yang muncul di pajak online adalah objek pajak yang dalam database BPRD jakarta sudah terisi dengan NIK/NPWP wajib pajak</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 wow fadeInUp" data-wow-duration="300ms" data-wow-delay="0ms">
                    <div class="media service-box">
                        <div class="media-body">
                            <img src="{{ asset('assets/06.png') }}">
                            <p>Jika objek pajak yang dimiliki oleh wajib pajak tidak muncul silahkan hubungi / email UPPRD atau Samsat terdekat</p>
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

<section id="work-process" style="background: url('{{ asset('assets/bg_informasi.jpg') }}');
    background-position: left bottom;
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed;">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title text-center wow fadeInDown">Informasi Pelayanan</h2>
        </div>

        <div class="row text-center">
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="wow fadeInUp information-detail" data-wow-duration="400ms" data-wow-delay="0ms">
                    <img src="{{ asset('assets/setoran.png') }}">
                    <h3>Pembayaran Setoran Masa</h3>
                    <p>Pembayaran Setoran Masa Pajak Hotel, Restoran, Hiburan, Parkir, Pajak Penerangan Jalan, Pajak Bahan Bakar Kendaraan Bermotor dengan Fasilitas Kode Bayar</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="wow fadeInUp information-detail" data-wow-duration="400ms" data-wow-delay="100ms">
                    <img src="{{ asset('assets/skpd.png') }}">
                    <h3>Pembayaran SKPD / STPD</h3>
                    <p>Pembayaran SKPD (Surat Ketetapan Pajak Daerah) / STPD  (Surat Tagihan Pajak Daerah)dengan fasilitas Kode Bayar</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="wow fadeInUp information-detail" data-wow-duration="400ms" data-wow-delay="200ms">
                    <img src="{{ asset('assets/pelaporan.png') }}">
                    <h3>Pelaporan Setoran Masa</h3>
                    <p>Pelaporan Setoran Masa Pajak Hotel, Restoran, Hiburan, Parkir, Pajak Penerangan Jalan, Pajak Bahan Bakar Kendaraan Bermotor</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="wow fadeInUp information-detail" data-wow-duration="400ms" data-wow-delay="300ms">
                    <img src="{{ asset('assets/lainnya.png') }}">
                    <h3>Pelayanan lainnya</h3>
                    <p>Seluruh pelayanan pajak daerah seperti Pelayanan Lapor Jual Kendaraan Bermotor, Pendaftaran Objek Pajak Restoran, Pendaftaran Objek Pajak Reklame dan Perpanjangan Pajak Reklame</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!--/#work-process-->

<section id="pricing">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title text-center wow fadeInDown">Kanal Pembayaran</h2>
            <p class="text-center wow fadeInDown">Berikut adalah list kanal pembayaran yang dapat dilakukan di aplikasi Pajak Online.</p>
        </div>
        <div class="row">
            @foreach ($channels as $channel)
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
<!--
<section id="testimonial" style="background-image: url('https://drive.google.com/uc?export=view&id=1wrx6kXjsvVzlL6UiI7Wb1umaV1hqRHqG')">
    <div class="container">
        <div class="row">
            <div class="col-sm-8 col-sm-offset-2">

                <div id="carousel-testimonial" class="carousel slide text-center" data-ride="carousel">
                    <div class="carousel-inner" role="listbox">
                        <div class="item active">
                            <p><img class="img-circle img-thumbnail" src="https://drive.google.com/uc?export=view&id=1cynO4kMVed9rxGsJf1ylj9kk9P_CIDDs" alt="" style="height: 80px;"></p>
                            <h4>Bayu Asmoro 28</h4>
                            <small>ADF</small>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit</p>
                        </div>
                        <div class="item">
                            <p><img class="img-circle img-thumbnail" src="https://drive.google.com/uc?export=view&id=1cynO4kMVed9rxGsJf1ylj9kk9P_CIDDs" alt="" style="height: 80px;"></p>
                            <h4>Dian Nurzamans</h4>
                            <small>BFF</small>
                            <p>sed do eiusmod tempor incididunt ut et dolore magna aliqua. Ut enim ad minim veniam</p>
                        </div>
                    </div>

                    <div class="btns">
                        <a class="btn btn-primary btn-sm" href="#carousel-testimonial" role="button" data-slide="prev">
                            <span class="fa fa-angle-left" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="btn btn-primary btn-sm" href="#carousel-testimonial" role="button" data-slide="next">
                            <span class="fa fa-angle-right" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
/#testimonial-->


<section id="get-in-touch">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title text-center wow fadeInDown">Lokasi Kantor</h2>
            <p class="text-center wow fadeInDown">Berikut adalah daftar lokasi Kantor Unit Pelayanan Pemungutan Pajak Daerah (UPPRD) DKI Jakarta. (<a href="http://bprd.jakarta.go.id/lokasi-unit-pelayanan/" target="_blank">Selengkapnya</a>)</p>
        </div>
    </div>
</section>
<!--/#get-in-touch-->


<section id="contact">
    <div id='map'></div>
</section>
<!--/#bottom-->
<!--
<section id="cta2" style="background-image: url('https://drive.google.com/uc?export=view&id=1aXQWtXC9IP-2hYZ1DzWJgK4nvyZ6MVx9');">
    <div class="container">
        <div class="text-center">
            <h2 class="wow fadeInUp" data-wow-duration="300ms" data-wow-delay="0ms"><span>e</span>BPHTB</h2>
            <p class="wow fadeInUp" data-wow-duration="300ms" data-wow-delay="100ms">Bea Perolehan Hak atas Tanah dan Bangunan (BPHTB) adalah salah satu jenis Pajak yang diselenggarakan pemungutannya oleh Badan Pendapatan Daerah. Badan Pendapatan Daerah merupakan Satuan Perangkat Kerja Daerah (SKPD) Pemerintah Provinsi DKI Jakarta yang bertugas dalam melakukan pemungutan, penagihan dan pengawasan pajak dan retribusi pada pemerintah Provinsi DKI Jakarta. BPRD memiliki visi memberikan pelayanan yang profesional dalam optimalisasi penerimaan pajak dan retribusi daerah.</p>
            <p class="wow fadeInUp" data-wow-duration="300ms" data-wow-delay="200ms"><a class="btn btn-danger btn-lg" href="https://ebphtb.jakarta.go.id" target="_blank">Ketahui Lebih Lanjut</a></p>
        </div>
    </div>
</section>
-->

<footer id="footer" style="background: url('{{ asset('assets/footer_bg.jpg') }}');
    background-position: center center;
    background-size: cover;
    background-repeat: no-repeat;">
    <div class="container">
        <div class="col-md-3 box-content">
            <img src="{{ asset('assets/bprd_logo_white.png') }}" height="110">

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

<!-- EDIT PPAT dan AJB -->
<div class="modal fade" id="modal-show" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">MODAL</h4>
            </div>
            <div class="modal-body">
                INI ISI MODAL
            </div>
        </div>
    </div>
</div>
<div class="show-popup-modal">

</div>
{{-- <div class="modal fade" id="modal-popup-news" tabindex="-1" role="dialog" aria-labelledby="modal-popup-newsTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLongTitle">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          ...
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div> --}}
@endsection

@push('style')
<style>
    #map {
        width: 100%;
        height: 600px;
    }
    .panel-modal-program {
        padding: 5px !important;
    }
    .program-modal-close {
        position: absolute !important;
        top: 0 !important;
        right: 0 !important;
        width: 45px !important;
        height: 45px !important;
        line-height: 36px !important;
        text-align: center !important;
        border: 0 !important;
        font-weight: bold !important;
        font-size: 30px !important;
        color: #fff !important;
        transition: background .2s !important;
    }
    .popup-desc {
        padding-top: 10px !important;
        font-size: 13px !important;
    }
</style>
@endpush

@push('script')
    {{-- <link rel="stylesheet" href="https://unpkg.com/leaflet@1.5.1/dist/leaflet.css" integrity="sha512-xwE/Az9zrjBIphAcBb3F6JVqxf46+CDLwfLMHloNu6KEQCAWi6HcDUbeOfBIptF7tcCzusKFjFw2yuvEpDL9wQ==" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.5.1/dist/leaflet.js" integrity="sha512-GffPMF3RvMeYyc1LWMHtK8EbPv0iNZ8/oTtHPx9/cc2ILxQ+u905qIwdpULaqDkyBKgOaB57QTMg7ztg8Jm2Og==" crossorigin=""></script> --}}
    <link rel="stylesheet" href="{{ asset('ext/leaflet/leaflet.css') }}"/>
    <script src="{{ asset('ext/leaflet/leaflet.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-F25NWLDTXG"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-F25NWLDTXG');
    </script>
<script>
    $(document).ready(function () {
        // active();
        setTimeout(function () {
        var cs = $('meta[name="csrf-token"]').attr("content");
        $.get("{{ url('/popup/active') }}", { _token: cs}, function(mod) {
            console.log(mod);
                if (mod.trim()) {
                    $(".show-popup-modal").html(mod);
                    $("#modal-program").modal({ show: true });
                }
            });
        }, 2100);

        // $("#modal-popup-news").modal();
    });
    Echo.channel('events').listen('RealTimeMessage', (e) => {
        console.log(e);
    });


    // var webSocket = new WebSocket('wss://pajakonline.jakarta.go.id:6001/app/735566');
    // var webSocket2 = new WebSocket('wss://10.15.90.91:6001/app/735566');

    // webSocket.onerror = function(event) {
    //     // onError(event)
    //     console.log('got error');
    //     console.log(event);

    // };

    // webSocket.onopen = function(event) {
    //     console.log('connected');
    //     console.log(event);
    // };

    // webSocket2.onerror = function(event) {
    //     // onError(event)
    //     console.log('got error');
    //     console.log(event);

    // };

    // webSocket2.onopen = function(event) {
    //     console.log('connected');
    //     console.log(event);
    // };
    var map = L.map('map').setView([-6.221537, 106.848369], 12);

    map.scrollWheelZoom.disable();

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    var LeafIcon = L.Icon.extend({
        options: {
            iconSize:     [48, 68],
            popupAnchor:  [0, -40]
        }
    });

    var bprdIcon = new LeafIcon({iconUrl: "{{ asset('assets/map-marker.png') }}"});
    var map_string = "";

    @foreach ($lokasis as $lokasi)
        var office_address = '{!! $lokasi->office_address !!}';
        var office_telp = '{!! $lokasi->office_telp !!}';
        var cleaned_office_telp = office_telp.replace(/<[^>]+>/g, '');
        var map_string = "<b>{{ $lokasi->office_unit }}</b><p>" + office_address + office_telp;
        L.marker([{{ $lokasi->office_latitude }}, {{ $lokasi->office_longitude }}], {icon: bprdIcon}).bindPopup(map_string).addTo(map);
    @endforeach
</script>
@endpush
