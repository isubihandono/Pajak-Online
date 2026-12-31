@extends('layouts.multi')
@section('title', 'eBPHTB')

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
                <a class="navbar-brand" href="{{url('/landing/bphtb')}}"><img src="{{asset('images/logo_bprd_fit.png')}}" alt="logo" height="80px"></a>
            </div>

            <div class="collapse navbar-collapse navbar-right">
                <ul class="nav navbar-nav">
                    <li class="scroll active"><a href="{{url('/')}}">Utama</a></li>
                    <li class="scroll"><a href="#features">Tentang BPHTB</a></li>
                    <li class="scroll"><a href="#services">Alur</a></li>
                    <li class="scroll"><a href="#about">Aturan</a></li>
                    <li class="scroll"><a href="#pricing">Pembayaran</a></li>
                </ul>
                <a class="btn btn-danger" href="{{url('login')}}">Masuk</a>
            </div>
        </div>
        <!--/.container-->
    </nav>
    <!--/nav-->
</header>
<!--/header-->

<section id="main-slider">
    <div class="owl-carousel">
        <div class="item" style="background-image: url('{{asset('images/slider/slide1.jpg')}}');">
            <div class="slider-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="carousel-content">
                                <h2><span>e</span>BPHTB</h2>
                                <p>Validasi dan Bayar BPHTB bisa online loh sekarang, <br>ga usah ke kantor pajak lagi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--/.item-->
        <div class="item" style="background-image: url('{{asset('images/slider/slide2.jpg')}}');">
            <div class="slider-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="carousel-content">
                                <h2><span>pajak</span>ONLINE</h2>
                                <p>Kamu tinggal login ke pajakonline, trus pilih menu BPHTB.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--/.item-->
    </div>
    <!--/.owl-carousel-->
</section>
<!--/#main-slider-->

<section id="features">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title text-center wow fadeInDown">Tentang BPHTB</h2>
            <p class="text-center wow fadeInDown">Bea Perolehan Hak atas Tanah dan Bangunan</p>
        </div>
        <div class="row">
            <div class="col-sm-6 wow fadeInLeft">
                <img class="img-responsive" src="{{asset('images/bphtb_ilust.jpg')}}" alt="">
            </div>
            <div class="col-sm-6">
                <div class="media service-box wow fadeInRight">
                    <div class="media-body">
                        <p>Bea Perolehan Hak atas Tanah dan Bangunan (BPHTB) adalah salah satu jenis Pajak yang diselenggarakan pemungutannya oleh Badan Pendapatan Daerah. Badan Pendapatan Daerah merupakan Satuan Perangkat Kerja Daerah (SKPD) Pemerintah Provinsi DKI Jakarta yang bertugas dalam melakukan pemungutan, penagihan dan pengawasan pajak dan retribusi pada pemerintah Provinsi DKI Jakarta. BPRD memiliki visi memberikan pelayanan yang profesional dalam optimalisasi penerimaan pajak dan retribusi daerah.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="services" style="background-color:#FAFAFA;">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title text-center wow fadeInDown">Alur e-BPHTB</h2>
            <p style="text-align: center; color: #9e9e9e;">Alur Proses e-BPHTB pada System Pajak Online</p>
        </div>
        <!-- row normal -->
        <div class="row portfolio-container" id="alur-normal">
            <div class="features">
                <div class="row" style="margin-top:-50px;">
                    <div class="col-md-3 col-sm-6">
                        <div class="media service-box">
                            <div class="media-body">
                                <img src="{{asset('images/alur_bphtb/1_login.png')}}">
                                <h4 style="color: #0eb3f0; font-weight: bold;">Login pada system E-BPHTB</h4>
                                <p>Wajib Pajak/PPAT melakukan login ke <a style="color: #0eb3f0;" href="https://pajakonline.jakarta.go.id/login">pajakonline.jakarta.go.id</a> dan tekan tombol <span style="color: #0eb3f0;">Masuk > Daftar BPPHTB</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="media service-box">
                            <div class="media-body">
                                <img src="{{asset('images\alur_bphtb\2_input_no_pbb.png')}}">
                                <h4 style="color: #0eb3f0; font-weight: bold;">Masukkan No PBB-P2</h4>
                                <p>Wajib Pajak / PPAT memasukkan<span style="color: #0eb3f0;"> NOP PBB-P2</span> yang akan ditransaksikan BPHTB-nya</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="media service-box">
                            <div class="media-body">
                                <img src="{{asset('images\alur_bphtb\3_cek_tagihan_pbb.png')}}">
                                <h4 style="color: #0eb3f0; font-weight: bold;">Cek Tagihan PBB-P2</h4>
                                <p>Sistem melakukan pengecekan <span style="color: #0eb3f0;"> tagihan PBB-P2</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="media service-box">
                            <div class="media-body">
                                <img src="{{asset('images\alur_bphtb\4_isi_form_sspd.png')}}">
                                <h4 style="color: #0eb3f0; font-weight: bold;">Isi Form SSPD BPHTB</h4>
                                <p>Jika tidak ada tagihan PBB-P2, Wajib Pajak / PPAT dapat <span style="color: #0eb3f0;">isi Form SSPD BPHTB</span>. Kemudian pada Bagian Perhitungan BPHTB, pilih Permohonan Pelayanan <span style="color: #0eb3f0;">“Tanpa Permohonan”</span>.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="media service-box">
                            <div class="media-body">
                                <img src="{{asset('images\alur_bphtb\5_metode_pembayaran.png')}}">
                                <h4 style="color: #0eb3f0; font-weight: bold;">Pilih Metode Pembayaran</h4>
                                <p>Wajib Pajak / PPAT memilih <span style="color: #0eb3f0;">Metode Pembayaran</span> & mendapatkan <span style="color: #0eb3f0;">Kode Bayar</span>.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="media service-box">
                            <div class="media-body">
                                <img src="{{asset('images\alur_bphtb\6_proses_pembayaran.png')}}">
                                <h4 style="color: #0eb3f0; font-weight: bold;">Proses Pembayaran</h4>
                                <p>Wajib Pajak / PPAT Membayar Kode Bayar melalui <span style="color: #0eb3f0;">Kanal Pembayaran</span> yang telah bekerja sama dengan BAPENDA DKI.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="media service-box">
                            <div class="media-body">
                                <img src="{{asset('images\alur_bphtb\Proses 07.svg')}}">
                                <h4 style="color: #0eb3f0; font-weight: bold;">Isi Form Tambah Pelayanan</h4>
                                <p>Wajib Pajak / PPAT mengisi <span style="color: #0eb3f0;">Form Tambah Permohonan Pelayanan</span> dan mengunggah <span style="color: #0eb3f0;">Dokumen AJB</span> yang sudah ditandatangani dan memberikan tanggal AJB</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="media service-box">
                            <div class="media-body">
                                <img src="{{asset('images\alur_bphtb\Proses 08.svg')}}">
                                <h4 style="color: #0eb3f0; font-weight: bold;">Cetak SSPD Terlaporkan</h4>
                                <p><span style="color: #0eb3f0;">SSPD BPHTB Elektronik Terlaporkan</span> telah dapat dicetak</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="media service-box">
                            <div class="media-body">
                                <img src="{{asset('images\alur_bphtb\Proses 09.svg')}}">
                                <h4 style="color: #0eb3f0; font-weight: bold;">Proses Verifikasi Petugas</h4>
                                <p>Petugas Bapenda akan melakukan <span style="color: #0eb3f0;">Verifikasi / Penelitian</span> terhadap berkas SSPD BPHTB secara elektronik dalam waktu <span style="color: #0eb3f0;">30 Hari</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="media service-box">
                            <div class="media-body">
                                <img src="{{asset('images\alur_bphtb\Proses 10.svg')}}">
                                <h4 style="color: #0eb3f0; font-weight: bold;">Cetak SSPD Terverifikasi</h4>
                                <p><span style="color: #0eb3f0;">SSPD BPHTB Elektronik Terverifikasi</span> dapat dicetak.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container" style="background-color:#DCF2FA; border-radius:10px; margin-top:30px;">
                <div style="margin:30px;">
                    <h4 style="color: #0eb3f0; margin-top:30px;"><img src="{{asset('images\alur_bphtb\informasipenting.svg')}}" style="margin-right:5px; margin-top:-2px; width:20px; height:20px;">Informasi Penting</h4>
                    <ul>
                        <li>Untuk transaksi <span style="color: #0eb3f0;">Pembagian Hak Bersama</span>, silahkan untuk <span style="color: #0eb3f0;">centang kotak (APHB)</span> dan masukan jumlah bagian yang dialihkan;</li>
                        <li>Untuk transaksi <span style="color: #0eb3f0;">Pengenaan BPHTB 0%</span>, untuk kepemilikan pertama kali berdasarkan <span style="color: #0eb3f0;">Pergub 126 Tahun 2017</span>, silahkan untuk <span style="color: #0eb3f0;">centang kotak (Ajukan Pengenaan 0% (NolPersen) BPHTB untuk NPOP dibawah 2M)</span>;</li>
                        <li>Untuk transaksi <span style="color: #0eb3f0;">Waris, Hibah, dan Hibah Wasiat</span> yang memiliki <span style="color: #0eb3f0;">Pengurangan 50%</span>, silahkan untuk <span style="color: #0eb3f0;">centang kotak (Pengurangan)</span></li>
                        <li>Untuk jenis <span style="color: #0eb3f0;">objek Non Objek Pajak</span>, pada form Jenis Objek, <span style="color: #0eb3f0;">pilih Non Objek Pajak</span>. Dan tidak ada proses pembayaran dan user diarahkan untuk mengisi data dan upload berkas di formulir tambah pelayanan.</li>
                    </ul>
                </div>
            </div>
        </div>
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
            <h2 class="section-title text-center wow fadeInDown">Dasar Aturan BPHTB</h2>
            <p class="text-center wow fadeInDown">Berikut adalah beberapa dasar aturan dari Bea Perolehan Hak atas Tanah dan Bangunan</p>
        </div>
        <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
            <div class="panel panel-default">
                <div class="panel-heading" role="tab" id="headingOne">
                    <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            PERGUB NO. 24 Tahun 2018
                        </a>
                    </h4>
                </div>
                <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                    <div class="panel-body">
                        Tentang: Tindak lanjut Pasal 7 ayat (3) Peraturan Daerah Nomor 16 Tahun 2011 tentang Pajak Bumi dan Bangunan Perdesaan dan Perkotaan, perlu menetapkan Peraturan Gubernur tentang Penetapan Nilai Jual Objek Pajak Bumi dan Bangunan Perdesaan dan Perkotaan Tahun 2018 (Lampiran Jakarta Timur). (<a href="http://bprd.jakarta.go.id/downloads/?did=260" target="_blank">lebih lanjut</a>)
                    </div>
                </div>
            </div>
            <div class="panel panel-default">
                <div class="panel-heading" role="tab" id="headingTwo">
                    <h4 class="panel-title">
                        <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            PERGUB No. 88 Tahun 2018
                        </a>
                    </h4>
                </div>
                <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                    <div class="panel-body">
                        Tentang: Penyitaan objek pajak berupa benda bergerak dan/ atau benda tidak bergerak dalam rangka penegakan hukum oleh instansi penegak hukum sesuai dengan peraturan perundang-undangan, menyebabkan objek pajak tersebut berada dalam penguasaan negara, sehingga perlu diberikan pembebasan pajak. (<a href="http://bprd.jakarta.go.id/downloads/?did=272" target="_blank">lebih lanjut</a>)
                    </div>
                </div>
            </div>
            <div class="panel panel-default">
                <div class="panel-heading" role="tab" id="headingThree">
                    <h4 class="panel-title">
                        <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            PERDA No 18 Tahun 2010
                        </a>
                    </h4>
                </div>
                <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                    <div class="panel-body">
                        Tentang: Bea Perolehan Hak atas Tanah dan Bangunan. (<a href="http://bprd.jakarta.go.id/downloads/?did=5" target="_blank">lebih lanjut</a>)
                    </div>
                </div>
            </div>
            <div class="panel panel-default">
                <div class="panel-heading" role="tab" id="headingThree">
                    <h4 class="panel-title">
                        <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            PERGUB No. 126/2017
                        </a>
                    </h4>
                </div>
                <div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                    <div class="panel-body">
                        Tentang: Penyempurnaan untuk WP Pribadi Pengenaan 0% (nol Persen) atas Bea Perolehan Hak atas Tanah dan Bangunan (BPHTB) terhadap Perolehan Hak Pertama Kali dengan Nilai Perolehan Objek Pajak sampai Dengan Rp. 2.000.000.000,00 (Dua Milyar Rupiah). (<a href="http://bprd.jakarta.go.id/downloads/?did=220" target="_blank">lebih lanjut</a>)
                    </div>
                </div>
            </div>
            <br><br>
            <center>
                <a class="btn btn-primary btn-lg" href="http://bprd.jakarta.go.id/downloads/?category=11" target="_blank">Selengkapnya</a>
            </center>
        </div>
    </div>
</section>
<!--/#about-->

<section id="pricing">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title text-center wow fadeInDown">Kanal Pembayaran</h2>
            <p class="text-center wow fadeInDown">Berikut adalah list kanal pembayaran yang dapat dilakukan di aplikasi Pajak Online.</p>
        </div>

        <div class="row">
            <div class="col-sm-4 col-md-4">
                <div class="wow zoomIn" data-wow-duration="400ms" data-wow-delay="0ms">
                    <ul class="pricing featured">
                        <li class="plan-header">
                            <div class="plan-name">
                                Teller
                            </div>
                        </li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;Bank BJB</li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;PT. POS Indonesia</li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;BRI</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;BNI</li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;Bank Mandiri</li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;BTN</li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;Bank Bukopin</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;BCA</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;Bank CIMB Niaga</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;Bank Maybank</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;Bank Danamon</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;Bank Mega</li>
                    </ul>
                </div>
            </div>
            <div class="col-sm-4 col-md-4">
                <div class="wow zoomIn" data-wow-duration="400ms" data-wow-delay="200ms">
                    <ul class="pricing featured">
                        <li class="plan-header">
                            <div class="plan-name">
                                ATM
                            </div>
                        </li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;Bank BJB</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;PT. POS Indonesia</li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;BRI</li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;BNI</li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;Bank Mandiri</li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;BTN</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;Bank Bukopin</li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;BCA</li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;Bank CIMB Niaga</li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;Bank Maybank</li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;Bank Danamon</li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;Bank Mega</li>
                    </ul>
                </div>
            </div>
            <div class="col-sm-4 col-md-4">
                <div class="wow zoomIn" data-wow-duration="400ms" data-wow-delay="400ms">
                    <ul class="pricing featured">
                        <li class="plan-header">
                            <div class="plan-name">
                                Internet Banking
                            </div>
                        </li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;Bank BJB</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;PT. POS Indonesia</li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;BRI</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;BNI</li>
                        <li><i class="fas fa-check-circle text-success"></i> &nbsp;&nbsp;Bank Mandiri</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;BTN</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;Bank Bukopin</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;BCA</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;Bank CIMB Niaga</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;Bank Maybank</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;Bank Danamon</li>
                        <li><i class="fas fa-times-circle text-danger"></i> &nbsp;&nbsp;Bank Mega</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--/#pricing-->

<footer id="footer" style="background: url('{{asset('images/footer_bg.jpg')}}');
    background-position: center center;
    background-size: cover;
    background-repeat: no-repeat;">
    <div class="container">
        <div class="col-md-3 box-content">
            <img src="{{asset('images/bprd_logo_white.png')}}" height="65">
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
@endsection

@push('script')
<script>
    $(".button-group > .button").click(function() {
        var idjenis = this.id;
        $(".button-group > .button").removeClass("active");
        $(this).addClass("active");
        console.log(idjenis);
        $('#alur-aphb').hide();
        $('#alur-pengenaan').hide();
        $('#alur-pengurangan').hide();
        $('#alur-nonop').hide();
        if (idjenis === '2') {
            $('#alur-normal').hide();
            $('#alur-aphb').show();
            $('#alur-pengenaan').hide();
            $('#alur-pengurangan').hide();
            $('#alur-nonop').hide();
        } else if (idjenis === "3") {
            $('#alur-normal').hide();
            $('#alur-aphb').hide();
            $('#alur-pengenaan').show();
            $('#alur-pengurangan').hide();
            $('#alur-nonop').hide();
        } else if (idjenis === "4") {
            $('#alur-normal').hide();
            $('#alur-aphb').hide();
            $('#alur-pengenaan').hide();
            $('#alur-pengurangan').show();
            $('#alur-nonop').hide();
        } else if (idjenis === "5") {
            $('#alur-normal').hide();
            $('#alur-aphb').hide();
            $('#alur-pengenaan').hide();
            $('#alur-pengurangan').hide();
            $('#alur-nonop').show();
        } else {
            $('#alur-normal').show();
            $('#alur-aphb').hide();
            $('#alur-pengenaan').hide();
            $('#alur-pengurangan').hide();
            $('#alur-nonop').hide();
        }
    });
</script>
@endpush