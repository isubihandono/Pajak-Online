<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Pajak Online Jakarta | Badan Pendapatan Daerah - DKI Jakarta</title>
    <!-- Favicon-->
    <link rel="icon" href="{{asset('images')}}/icon.png" type="image/x-icon">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Fonts -->
    {{-- <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet" type="text/css"> --}}
    <link href="{{asset('ext')}}/font/roboto/roboto.css" rel="stylesheet">
    <!-- <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css"> -->
    <link href="{{asset('ext')}}/materialicon/material-icons.css" rel="stylesheet">

    <!-- Bootstrap Core Css -->
    <link href="{{asset('template/adminbsb')}}/plugins/bootstrap/css/bootstrap.css" rel="stylesheet">

    <!-- Waves Effect Css -->
    <link href="{{asset('template/adminbsb')}}/plugins/node-waves/waves.css" rel="stylesheet" />

    <!-- Animation Css -->
    <link href="{{asset('template/adminbsb')}}/plugins/animate-css/animate.css" rel="stylesheet" />

    <!-- Morris Chart Css-->
    <link href="{{asset('template/adminbsb')}}/plugins/morrisjs/morris.css" rel="stylesheet" />

    <!-- Sweetalert Css -->
    <link href="{{ asset('template/adminbsb/plugins/sweetalert/sweetalert.css') }}" rel="stylesheet" />
    <link href="{{ asset('template/toastr/build/toastr.min.css') }}" rel="stylesheet" />
    @stack('style')

    <!-- Font Css -->
    <link href="{{asset('ext/font')}}/font.css" rel="stylesheet">

    <!-- Custom Css -->
    <link href="{{asset('template/adminbsb')}}/css/style.css" rel="stylesheet">

    <!-- AdminBSB Themes. You can choose a theme from css/themes instead of get all themes -->
    <link href="{{asset('template/adminbsb')}}/css/themes/all-themes.css" rel="stylesheet" />

    <style media="screen">
        #fit_profile_photo {
            margin-top: 5px;
            margin-left: 3px;
        }

        .image-relative {
            position: relative;
        }

        .material-icons.email {
            font-size: 30px !important;
        }

        .profile-overlay, .poster-overlay {
            height: 100%;
            width: 100%;
            position: absolute;
            background-color: rgba(0, 0, 0, 0.4);
            display: none;
            top: 0;
            left: 0;
        }

        .profile-overlay img, .poster-overlay img {
            margin: 0;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .text {
            padding: 5px 10px 0 5px !important;
        }

        .sidebar .user-info .info-container {
            top: 23px !important;
            left: 5px !important;
        }

        .sidebar .user-info {
            font-size: 13px !important;
            padding: 0 !important;
            white-space: normal !important;
        }

        .sidebar .user-info .info-container .email {
            white-space: normal !important;
            margin-left: 2px !important;
            font-size: 12px;
        }

        .sidebar .user-info .info-container .user-helper-dropdown {
            top: -5px !important;
            right: 20px !important;
        }

        .col-md-2 {
            width: 20% !important;
        }

        .col-filter-jenis-pajak {
            margin-top: 20px;
        }

        .col-filter-tanggal {
            margin-top: 20px;
        }

        .card-filter-jenis-pajak {
            height: 150px;
        }

        .card-filter-tanggal {
            height: 150px;
        }

        .select2-container{
            width: 100% !important;
        }

        .border-bottom-menu {
            border-bottom: 1px solid #a2a2a2;
        }

        .sidebar .menu .list a {
            border-bottom:1px solid #a2a2a2;
        }

        .sidebar .menu .list .ml-menu li a {
          border-bottom: initial;
          background-color: #f3f3f3;
        }

        ::-webkit-scrollbar {
            width: 6px!important;
            height: 6px!important;
        }

        ::-webkit-scrollbar-thumb {
            background-color: rgba(0,0,0,.3);
        }

        ul.list{
            overflow-y: scroll !important;
        }

        .toast-top-right {
            top: 20px !important;
            right: 3vw !important;
        }
    </style>

</head>

<body class="theme-red" style="background-image: url({{asset('images/login.png')}});
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed;
    min-height: 100vh;">
    <!-- Page Loader -->
    <div class="page-loader-wrapper">
        <div class="loader">
            <div class="preloader">
                <div class="spinner-layer pl-red">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
            </div>
            <p>Tunggu Sebentar...</p>
        </div>
    </div>
    <!-- #END# Page Loader -->
    <!-- Overlay For Sidebars -->
    <div class="overlay"></div>
    <!-- #END# Overlay For Sidebars -->
    <!-- Top Bar -->
    <nav class="navbar bg-white">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a href="javascript:void(0);" class="bars col-blue-grey"></a>
                <a class="navbar-brand col-blue-grey" href="{{url('/petugas')}}">
                <img src="{{ asset('assets/LOGO BAPENDA-01.png') }}" style="height:35px;margin-top:-10px;display:inline-block;" alt="Logo" id="fit_logo" />
                Pajak Online | Badan Pendapatan Daerah - DKI Jakarta</a>
            </div>
            <?php
                // $user = Auth::User();
                // $notifikasi = notifikasiPetugas($user);
                // $notifikasiSurat = notifikasiSuratPetugas($user);
            ?>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    <!-- Message Pelayanan -->
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <i class="material-icons col-red">question_answer</i>
                                <span class="label-count message-count">0</span>
                        </a>
                        <ul class="dropdown-menu col-black">
                            <li class="header">Pesan Pelayanan</li>
                            <li class="body">
                                <ul class="menu list-message-item" id="list-message-item"></ul>
                            </li>
                            <li class="footer">
                                <a href="{{ url('petugas/messaging') }}">Lihat semua</a>
                            </li>
                        </ul>
                    </li>
                    <!-- Notifications -->
                    <li class="dropdown" id="notification-list">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <i class="material-icons col-red">notifications</i>
                                <span class="label-count notification-count">0</span>
                        </a>
                        <ul class="dropdown-menu col-black">
                            <li class="header">NOTIFIKASI</li>
                            <li class="body">
                                <ul class="menu" id="notif-petugas"></ul>
                            </li>
                            <li class="footer">
                                <a href="{{ url('petugas/messaging') }}">Lihat semua</a>
                            </li>
                        </ul>
                    </li>
                    <!-- #END# Notifications -->
                    <li>
                        <a href="javascript:void(0);" onclick="if(confirm('Yakin mau keluar Aplikasi?')) { event.preventDefault(); document.getElementById('logout-form').submit(); }"><i class="material-icons col-red">input</i><span class="label-count">Keluar</span>
                        </a>
                        <form id="logout-form" action="{{ route('petugas.logout') }}" method="POST" style="display: none;">
                        @csrf
                        </form>
                    </li>
                    <!-- #END# Notifications -->
                </ul>
            </div>
        </div>
    </nav>

    <!-- #Top Bar -->
    <section>
        <!-- Left Sidebar -->
        <aside id="leftsidebar" class="sidebar">
            <!-- User Info -->
            <div class="user-info" style="background-image: url('{{asset('images/poster.jpg')}}');">
                <div class="image">
                    <img src="{{asset('template/adminbsb')}}/images/user.png" width="48" height="48" alt="User" id="fit_profile_photo" />
                </div>
                <div class="info-container">
                    <?php
                        $user = Auth::User();
                        $unreadMessage = $user ? $user->unreadMessageCounter() : 0;
                    ?>
                    <div class="name" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="text-shadow: 2px 2px 2px black; position: absolute; top: -20px;">{{$user->nama}}</div>
                    {{-- <div class="unitkerja" style="color: white; text-shadow: 2px 2px 2px black;">{{ App\Model\Kantor::where('id', $user->kantorid)->first()->unitkerja }}</div> --}}
                    <div class="email" style="text-shadow: 2px 2px 2px black;">{{$user->alamatemail}}</div>
                    <div class="btn-group user-helper-dropdown">
                        <i class="material-icons email" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">keyboard_arrow_down</i>
                        <ul class="dropdown-menu pull-right">
                            <li><a href="/petugas/profil"><i class="material-icons">person</i>Profile</a></li>
                            <li role="seperator" class="divider"></li>
                            <li>
                                <a href="javascript:void(0);" onclick="if(confirm('Yakin mau keluar Aplikasi?')) { event.preventDefault(); document.getElementById('logout-form').submit(); }"><i class="material-icons">input</i>Sign Out
                                </a>
                                <form id="logout-form" action="{{ route('petugas.logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- #User Info -->
            <?php
            $home_active = request()->is('petugas') ? ' class="active"' : '';
            $pr_active = request()->segment(2) == 'profil' ? ' class="active"' : '';
            $pp_active = request()->segment(2) == 'pelaporan' ? ' class="active"' : '';
            $tt_active = request()->segment(2) == 'ttdsk' || request()->segment(2) == 'tte' ? ' class="active"' : '';
            $pl_active = request()->segment(2) == 'pelayanan' ? ' class="active"' : '';
            $lp_active = request()->segment(2) == 'laporan' ? ' class="active"' : '';
            $msg_active = request()->segment(2) == 'messaging' ? ' class="active"' : '';
            $super_active = request()->segment(1) == 'superadmin' ? ' class="active"' : '';
            ?>
            <!-- Menu -->
            <div class="menu">
                <ul class="list">
                    <li> <a href="#!" style="cursor: auto;">{{ App\Model\Kantor::where('id', $user->kantorid)->first()->unitkerja }}</a></li>
                    <li class="header active">MAIN NAVIGATION</li>
                    <li <?=$pr_active?>>
                        <a href="{{ url('/petugas/profil') }}">
                            <i class="material-icons">face </i>
                            <span>Profil</span>
                        </a>
                    </li>
                    <li <?=$msg_active?>>
                        <a href="{{ url('/petugas/messaging') }}">
                            <i class="material-icons">question_answer </i>
                            <span>Pesan Layanan <span class="badge" style="margin:0; background-color: #7eb7d8" id="unreadMessage">{{$unreadMessage}}</span></span>
                        </a>
                    </li>
                    <li <?=$home_active?>>
                        <a href="{{url('/petugas')}}">
                            <i class="material-icons">home</i>
                            <span>Beranda</span>
                        </a>
                    </li>

                    <!--
                    <li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">swap_calls</i>
                            <span>Registrasi</span>
                        </a>
                        <ul class="ml-menu">
                            <li>
                                <a href="pages/ui/alerts.html">Registrasi Wajib Pajak</a>
                            </li>
                        </ul>
                    </li> -->
                    <li <?=$pp_active?>>
                        <a href="{{ url('/petugas/pelaporan') }}">
                            <i class="material-icons">assignment_ind</i>
                            <span>Pelaporan Pajak</span>
                        </a>
                    </li>
                    <!-- <li <? //$pl_active?>>
                        <a href="{{ url('/petugas/pelayanan') }}">
                        <i class="material-icons">assignment</i>
                        <span>Pelayanan Pajak</span>
                    </a>
                    </li> -->
                    <li <?=$pl_active?>>
                                <a href="javascript:void(0);" class="menu-toggle">
                                <i class="material-icons">assignment</i>
                                    <span>Pelayanan</span>
                                </a>
                                <ul class="ml-menu">
                                    <li>
                                        <a href="{{ url('/petugas/pelayanan') }}">Pelayanan Khusus</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('/petugas/umum') }}">Pelayanan Umum</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('/petugas/exclude-esppt') }}">ESSPT yang di kecualikan</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('/petugas/include-esppt') }}">Pelayanan penghapusan pengunduh ESPPT</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('/petugas/bphtb/pelayanan/pembatalan') }}">Pembatalan permohonan BPHTB Kel. 3</a>
                                    </li>
                                    @if ((auth()->user()->isKaUnit() !== false) || (auth()->user()->isKaBadan() !== false))
                                    <li>
                                        <a href="{{ url('/petugas/pelayanan/disposisi') }}">Disposisi</a>
                                    </li>
                                    @endif
                                </ul>
                            </li>

                    <!-- <li <?=$lp_active?>>
                        <a href="{{ url('/petugas/laporan') }}">
                        <i class="material-icons">description</i>
                        <span>Laporan Pajak</span>
                    </a>
                    </li> -->
                    <li <?=$lp_active?>>
                        <a href="javascript:void(0);" class="menu-toggle">
                        <i class="material-icons">description</i>
                        <span>Laporan</span>
                        </a>
                        <ul class="ml-menu">
                            <!-- <li>
                                <a href="{{ url('/petugas/rekap/sk') }}">Surat Keluar</a>
                            </li>
                            <li>
                                <a href="{{ url('/petugas/rekap/sptpd') }}">SPTPD</a>
                            </li> -->
                            <li>
                                <a href="{{ url('/petugas/rekap/pergub-60') }}">Status Proses Kompensasi</a>
                            </li>
                            <li>
                                <a href="{{ url('/petugas/rekap/detail_lhp_pergub-60') }}">Detil Data LHP</a>
                            </li>
                            <li>
                                <a href="{{ url('/petugas/rekap/detail_kompensasi_pergub-60') }}">Detil Data Kompensasi</a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="menu-toggle ">
                                    <span>Rekap Progres</span>
                                </a>
                                <ul class="ml-menu" style="display: none;">
                                    <li>
                                        <a href="{{ url('/petugas/rekap/progres_pergub60/pajak-online') }}" >
                                            <span>Rekap permohonan dari pajol</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ url('/petugas/rekap/progres_pergub60/simpbb') }}" >
                                            <span>Rekap permohonan manual</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="menu-toggle ">
                                    <span>Rekap Detil Progres</span>
                                </a>
                                <ul class="ml-menu" style="display: none;">
                                    <li>
                                        <a href="{{ url('/petugas/rekap/detil_progres_pergub60/pajak-online') }}" >
                                            <span>Rekap permohonan dari pajol</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ url('/petugas/rekap/detil_progres_pergub60/simpbb') }}" >
                                            <span>Rekap permohonan manual</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a href="{{ url('/petugas/rekap/wajib-pajak') }}">Daftar Wajib Pajak</a>
                            </li>

                        </ul>
                    </li>
                    <li <?=$tt_active?>>
                        <a href="javascript:void(0);" class="menu-toggle">
                        <i class="material-icons">create</i>
                        <span>Tanda Tangan Elektronik</span>
                        </a>
                        <ul class="ml-menu">
                            @if (auth()->user()->isKaUnit() !== false)
                            <li>
                                <a href="{{ url('/petugas/tte/salinan_esppt') }}">Cetak Salinan ESPPT</a>
                            </li>
                            @endif
                            <li>
                                <a href="{{ url('/petugas/ttdsk') }}">Surat Keluar</a>
                            </li>
                            <li>
                                <a href="{{ url('/petugas/ttdsk_lhp_pergub60') }}">LHP Pergub 60/2021</a>
                            </li>
                            <li>
                                <a href="{{ url('/petugas/ttdsk_skpdlb_pergub60') }}">SKPDLB Pergub 60/2021</a>
                            </li>
                            <li>
                                <a href="{{ url('/petugas/ttdsk_pbk_pergub60') }}">PBK Pergub 60/2021</a>
                            </li>
                            <li>
                                <a href="{{ url('/petugas/pelunasan_bertahap') }}">Angsuran (Insentif Fiskal)</a>
                            </li>
                            @if (auth()->user()->isKaUnit() !== false)
                                <li>
                                    <a href="{{ url('/petugas/tte/pernop') }}">Cetak ESPPT Per Nop</a>
                                </li>
                            @endif
                            @if (auth()->user()->isKaUnit() !== false)
                                <li>
                                    <a href="{{ url('/petugas/tte/massal') }}">Cetak Massal ESPPT</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                </li>
                @if(auth()->user()->superadmin == 1)
                <li <?=$super_active?>>
                    <a href="javascript:void(0);" class="menu-toggle">
                        <i class="material-icons">build</i>
                        <span>Referensi</span>
                    </a>
                    <ul class="ml-menu">
                        <li>
                            <a href="{{ url('superadmin/berita/') }}">Berita</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/popup/') }}">Popup</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/ref_faq/') }}">FAQ</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/dokumen/') }}">Jenis Dokumen</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/pelayanan/') }}">Jenis Pelayanan</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/persyaratan/') }}">Persyaratan Dokumen (SLA)</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/infoperwakilannegaraasing/') }}">Info Perwakilan Negara Asing</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/petugas/') }}">Petugas</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/kanalpembayaran/') }}">Kanal Pembayaran</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/petunjukpembayaran/') }}">Petunjuk Pembayaran</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/bankpembayaran/') }}">Bank Pembayaran</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/user/') }}">User</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/ppat/') }}">PPAT</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/ppat-exception/') }}">PPAT yang di kecualikan</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/sptpd/') }}">Info SPTPD</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/jenispelayanan/') }}">Jenis Pelayanan</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/jpelayanandetail/') }}">Jenis Pelayanan Detail</a>
                        </li>
                        <li>
                            <a href="{{ url('superadmin/dokumenpelayanan/') }}">Template Dokumen Pelayanan</a>
                        </li>
                    </ul>
                </li>
                @endif
                <!--<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">view_list</i>
                            <span>Laporan</span>
                        </a>
                        <ul class="ml-menu">
                            <li>
                                <a href="pages/tables/normal-tables.html">Pendaftaran Objek</a>
                            </li>
                            <li>
                                <a href="pages/tables/jquery-datatable.html">Bantuan</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="pages/changelogs.html">
                            <i class="material-icons">update</i>
                            <span>Tanda Terima</span>
                        </a>
                    </li> -->
                </ul>
            </div>
            <!-- #Menu -->
            <!-- Footer -->
            <div class="legal">
                <div class="copyright">
                    &copy; 2019 <a href="javascript:void(0);">Bapenda</a>.
                </div>
                <div class="version">
                    <b>Version: </b> 1.0
                </div>
            </div>
            <!-- #Footer -->
        </aside>
        <!-- #END# Left Sidebar -->
        <!-- Right Sidebar -->
        <aside id="rightsidebar" class="right-sidebar">
            <ul class="nav nav-tabs tab-nav-right" role="tablist">
                <li role="presentation" class="active"><a href="#skins" data-toggle="tab">SKINS</a></li>
                <li role="presentation"><a href="#settings" data-toggle="tab">SETTINGS</a></li>
            </ul>
            <div class="tab-content">
                <div role="tabpanel" class="tab-pane fade in active in active" id="skins">
                    <ul class="demo-choose-skin">
                        <li data-theme="red" class="active">
                            <div class="red"></div>
                            <span>Red</span>
                        </li>
                        <li data-theme="pink">
                            <div class="pink"></div>
                            <span>Pink</span>
                        </li>
                        <li data-theme="purple">
                            <div class="purple"></div>
                            <span>Purple</span>
                        </li>
                        <li data-theme="deep-purple">
                            <div class="deep-purple"></div>
                            <span>Deep Purple</span>
                        </li>
                        <li data-theme="indigo">
                            <div class="indigo"></div>
                            <span>Indigo</span>
                        </li>
                        <li data-theme="blue">
                            <div class="blue"></div>
                            <span>Blue</span>
                        </li>
                        <li data-theme="light-blue">
                            <div class="light-blue"></div>
                            <span>Light Blue</span>
                        </li>
                        <li data-theme="cyan">
                            <div class="cyan"></div>
                            <span>Cyan</span>
                        </li>
                        <li data-theme="teal">
                            <div class="teal"></div>
                            <span>Teal</span>
                        </li>
                        <li data-theme="green">
                            <div class="green"></div>
                            <span>Green</span>
                        </li>
                        <li data-theme="light-green">
                            <div class="light-green"></div>
                            <span>Light Green</span>
                        </li>
                        <li data-theme="lime">
                            <div class="lime"></div>
                            <span>Lime</span>
                        </li>
                        <li data-theme="yellow">
                            <div class="yellow"></div>
                            <span>Yellow</span>
                        </li>
                        <li data-theme="amber">
                            <div class="amber"></div>
                            <span>Amber</span>
                        </li>
                        <li data-theme="orange">
                            <div class="orange"></div>
                            <span>Orange</span>
                        </li>
                        <li data-theme="deep-orange">
                            <div class="deep-orange"></div>
                            <span>Deep Orange</span>
                        </li>
                        <li data-theme="brown">
                            <div class="brown"></div>
                            <span>Brown</span>
                        </li>
                        <li data-theme="grey">
                            <div class="grey"></div>
                            <span>Grey</span>
                        </li>
                        <li data-theme="blue-grey">
                            <div class="blue-grey"></div>
                            <span>Blue Grey</span>
                        </li>
                        <li data-theme="black">
                            <div class="black"></div>
                            <span>Black</span>
                        </li>
                    </ul>
                </div>
                <div role="tabpanel" class="tab-pane fade" id="settings">
                    <div class="demo-settings">
                        <p>GENERAL SETTINGS</p>
                        <ul class="setting-list">
                            <li>
                                <span>Report Panel Usage</span>
                                <div class="switch">
                                    <label><input type="checkbox" checked><span class="lever"></span></label>
                                </div>
                            </li>
                            <li>
                                <span>Email Redirect</span>
                                <div class="switch">
                                    <label><input type="checkbox"><span class="lever"></span></label>
                                </div>
                            </li>
                        </ul>
                        <p>SYSTEM SETTINGS</p>
                        <ul class="setting-list">
                            <li>
                                <span>Notifications</span>
                                <div class="switch">
                                    <label><input type="checkbox" checked><span class="lever"></span></label>
                                </div>
                            </li>
                            <li>
                                <span>Auto Updates</span>
                                <div class="switch">
                                    <label><input type="checkbox" checked><span class="lever"></span></label>
                                </div>
                            </li>
                        </ul>
                        <p>ACCOUNT SETTINGS</p>
                        <ul class="setting-list">
                            <li>
                                <span>Offline</span>
                                <div class="switch">
                                    <label><input type="checkbox"><span class="lever"></span></label>
                                </div>
                            </li>
                            <li>
                                <span>Location Permission</span>
                                <div class="switch">
                                    <label><input type="checkbox" checked><span class="lever"></span></label>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </aside>
        <!-- #END# Right Sidebar -->
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="block-header">
                <h2>@yield('title')</h2>
            </div>
            @if (strtotime($user->last_password_update_date) > (time() - (90 * 24 * 60 * 60 )))
                @yield('content')
            @else
            <div id="password-update" style="margin-top: 15vh;">
            <div class="modal-dialog modal-sm" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Password anda expired. Silakan ganti password.</h4>
                    </div>
                    <div class="modal-body">
                        <form id="password-update-form">
                            <div class="form-group form-float">
                                <div class="form-line">
                                    <input type="password" id="old_password" name="old_password" class="form-control" required>
                                    <label class="form-label">Password Lama <span class="col-red">*</span></label>
                                </div>
                            </div>
                            <div class="form-group form-float">
                                <div class="form-line">
                                    <input type="password" id="new_password" name="new_password" class="form-control" required>
                                    <label class="form-label">Password Baru <span class="col-red">*</span></label>
                                </div>
                            </div>
                            <div class="form-group form-float">
                                <div class="form-line">
                                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                                    <label class="form-label">Konfirmasi Password Baru <span class="col-red">*</span></label>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" name="submit" onclick="changePassword()">SIMPAN</button>
                        <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal" onclick="resetFormPassword()">RESET</button>
                    </div>
                </div>
            </div>
        </div>
        </div>
        @push('script')
            <script type="text/javascript">

            function resetFormPassword() {
                $('#password-update-form')[0].reset();
                $('#password-update-form').find('div.form-line').removeClass('focused');
            }

            function changePassword() {
                var old_password = $('#old_password').val();
                var new_password = $('#new_password').val();
                var confirm_password = $('#confirm_password').val();
                if (old_password && new_password && confirm_password) {
                    if (new_password === confirm_password) {
                        swal({
                            title: "Ubah Password",
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#DD6B55",
                            confirmButtonText: "Ya",
                            cancelButtonText: "Batal",
                            showLoaderOnConfirm: true,
                            closeOnConfirm: false
                        }, function () {
                            window.onkeydown = null;
                            window.onfocus = null;
                            $.ajax({
                                type: "POST",
                                url: "{{ url('petugas/profil/password/update') }}",
                                dataType: 'json',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    new_password:new_password,
                                    old_password:old_password
                                },
                                success: function(data) {
                                    if (data.success) {
                                        swal({
                                            title: "Berhasil!",
                                            text: data.message,
                                            type: "success",
                                        }, function() {
                                            location.reload();
                                        })
                                    } else {
                                        swal("Error!", data.message, "error");
                                        $('#old_password').focus();
                                        window.setTimeout(function () {
                                            $('#old_password').focus();
                                        }, 0);
                                    }
                                },
                                error: function(data) {
                                    swal("Error!", data, "error");
                                    console.log(data);
                                }
                            });
                        });
                    } else {
                        swal("Password Tidak Sama", "Harap cek kembali password baru yang dimasukkan", "error");
                    }
                } else {
                    swal("Password Kosong", "Harap isikan password anda", "error");
                }
            }
            </script>
        @endpush
        @endif
        </div>
    </section>

    <!-- Jquery Core Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/jquery/jquery.min.js"></script>

    <!-- Bootstrap Core Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/bootstrap/js/bootstrap.js"></script>

    <!-- Slimscroll Plugin Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/jquery-slimscroll/jquery.slimscroll.js"></script>

    <!-- Waves Effect Plugin Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/node-waves/waves.js"></script>

    <!-- Jquery CountTo Plugin Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/jquery-countto/jquery.countTo.js"></script>

    <!-- ChartJs -->
    <script src="{{asset('template/adminbsb')}}/plugins/chartjs/Chart.bundle.js"></script>

    <!-- SweetAlert Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/sweetalert/sweetalert.min.js') }}"></script>

    <!-- Custom Js -->
    <script src="{{asset('template/adminbsb')}}/js/admin.js"></script>

    <!-- Demo Js -->
    <script src="{{asset('template/adminbsb')}}/js/demo.js"></script>

    <script src="{{asset('template/toastr')}}/build/toastr.min.js"></script>
    <!-- Echo JS -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script type="text/javascript">
        // let base_app = "{{ url('/petugas/messaging/notif/list') }}";
        // c
        // Pusher.logToConsole = true;
        function get_list_message_notif() {
            $.ajax({
                url : "{{ url('/petugas/messaging/notif/list') }}",
                type: 'GET',
                data : null,
                processData: false,
                contentType: false,
                dataType:"JSON",
                beforeSend: function(){
                    // block_page('Data sedang di proses . . ');
                },
                success: function(data) {
                    // $.unblockUI();
                    if (data.code == 200)
                    {
                        if (data.data.length > 0) {
                            $('.list-message-item').html('');
                            $('.message-count').html(data.data.length);
                            data.data.forEach(notif => {
                                $('.list-message-item').append('<li><a href="{{url("petugas/messaging/")}}/'+notif.id+'"><div class="menu-info"><h4>'+notif.subject+'</h4></div></a></li>').last();
                            });
                        }else{
                            $('.notification-count').addClass('d-none');
                        }
                    }
                },
                error: function(data){
                    // $.unblockUI();
                }
            });
        }

        function get_list_notif() {
            $.ajax({
                url : "{{ url('/petugas/notification/list') }}",
                type: 'GET',
                data : null,
                processData: false,
                contentType: false,
                dataType:"JSON",
                beforeSend: function(){
                    // block_page('Data sedang di proses . . ');
                },
                success: function(data) {
                    // $.unblockUI();
                    // console.log(data);
                    // if (data.code == 200)
                    // {
                    //     if (data.data.length > 0) {
                            $('.notification-count').html(data.count);
                            $('#notif-petugas').html(data.list);

                    //         data.data.forEach(notif => {
                    //             $('.notif-petugas').append('<li><a href="{{url("petugas/messaging/")}}/'+notif.id+'"><div class="menu-info"><h4>'+notif.subject+'</h4></div></a></li>').last();
                    //         });
                    //     }else{
                    //         $('.notification-count').addClass('d-none');
                    //     }
                    // }
                },
                error: function(data){
                    // $.unblockUI();
                }
            });
        }
        get_list_message_notif();
        get_list_notif();
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": false,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }

        const isMessagingUrl = @json(request()->is('petugas/messaging/*')); // using laravel helper

        Echo.private('App.Petugas.{{ auth()->user()->kantorid }}')
        .listen('SendChatToKantor', (res) => {
            var audio = new Audio('{{ asset("asset/template/notification.mp3")}}');
            audio.play();
            if(isMessagingUrl) return;
            console.log(res);
            toastr.info('Anda mendapatkan pesan masuk, mohon di periksa!');
            get_list_message_notif();
            $('#unreadMessage').html(parseInt($('#unreadMessage').html()) + 1)
        });
    </script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-F25NWLDTXG"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-F25NWLDTXG');
    </script>
    @stack('script')

</body>

</html>
