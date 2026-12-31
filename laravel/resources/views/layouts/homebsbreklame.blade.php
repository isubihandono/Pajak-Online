<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Pajak Online Jakarta| Badan Pendapatan Daerah - DKI Jakarta</title>
    <!-- Favicon-->
    <link rel="icon" href="{{asset('images')}}/icon.png" type="image/x-icon">

    <!-- Google Fonts -->
    {{-- <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet" type="text/css"> --}}
    <link href="{{asset('ext')}}/font/roboto/roboto.css" rel="stylesheet">
    <!-- Font Awesome  -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
    <!-- <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css"> -->
    <link href="{{asset('ext')}}/materialicon/material-icons.css" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">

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
    @stack('style')

    <!-- Font Css -->
    <link href="{{asset('ext/font')}}/font.css" rel="stylesheet">

    <!-- Custom Css -->
    <link href="{{asset('template/adminbsb')}}/css/style2.css" rel="stylesheet">

    <!-- AdminBSB Themes. You can choose a theme from css/themes instead of get all themes -->
    <link href="{{asset('template/adminbsb')}}/css/themes/all-themes.css" rel="stylesheet" />

    <style type="text/css">
        .menu ul li {
            border-top: 7px solid white;
            border-left: 7px solid white;
            border-bottom: 7px solid white;
            color: #f47b70;
            font-weight: bold;
            margin: 0;
            padding: 0;
        }
        .menu ul li.active {
            border-left: 7px solid #f47b70;
        }
        .menu ul li a {
            padding: 5px 10px !important;
        }
        .menu ul li a i {
            font-size: 18px;
            padding: 7px 3px;
            width: 30px;
            text-align: center;
        }
    </style>
</head>
<?php
$user = Auth::User();
?>
<body class="theme-red ls-closed" style="background-image: linear-gradient(133deg, #fb917e, #209ed2 49%, #a1ddbb);
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed;">
    <img src="{{ asset('images/icon/background-top-left.png') }}" alt="" style="position: fixed; top: 5%; width: 200px; left: 5%; z-index: -1;">
    <img src="{{ asset('images/icon/background-top-right.png') }}" alt="" style="position: fixed; top: 10%; width: 200px; right: 0; z-index: -1;">
    <img src="{{ asset('images/icon/background-left-bottom.png') }}" alt="" style="position: fixed; bottom: 0; left: 0; z-index: -1;">
    <img src="{{ asset('images/icon/background-right-bottom.png') }}" alt="" style="position: fixed; bottom: 0; right: 0; z-index: -1;">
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
    <!-- <div class="overlay"></div> -->
    <!-- #END# Overlay For Sidebars -->
    <!-- Top Bar -->
    <nav class="navbar bg-white">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed col-blue-grey" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a href="javascript:void(0);" class="bars col-blue-grey"></a>
                <a class="navbar-brand col-blue-grey" href="{{url('/')}}">
                <img src="{{asset('images/logo_adb.png')}}" style="height:35px;margin-top:-10px;display:inline-block;" alt="Logo" id="fit_logo" /></a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    <li class="pull-right">
                        <a class="col-blue-grey" href="javascript:void(0);" onclick="if(confirm('Yakin mau keluar Aplikasi?')) { event.preventDefault(); document.getElementById('logout-form').submit(); }" title="Sign Out"><i class="material-icons">input</i>
                        </a>
                    </li>
                    <li class="pull-right"><a class="col-blue-grey p-t-10" href="{{ url('/profile') }}" title="Profile">{{$user->nama}}</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- #Top Bar -->
    <section>
        <!-- Left Sidebar -->
        <aside id="leftsidebar" class="sidebar">
            <!-- User Info -->
            <div class="user-info" style="background: url('{{asset('images/poster.png')}}') no-repeat;">
                <div class="info-container">
                    <?php
                        $user = Auth::User();
                    ?>
                    <div class="name" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="text-shadow: 2px 2px 2px black;">{{$user->nama}}</div>
                    <div class="email" style="text-shadow: 2px 2px 2px black;">{{$user->alamatemail}}</div>
                    <div class="btn-group user-helper-dropdown">
                        <i class="material-icons" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">keyboard_arrow_down</i>
                        <ul class="dropdown-menu pull-right">
                            <li><a href="javascript:void(0);"><i class="material-icons">person</i>Profile</a></li>
                            <li role="seperator" class="divider"></li>
                            <li>
                                <a href="javascript:void(0);" onclick="if(confirm('Yakin mau keluar Aplikasi?')) { event.preventDefault();
                            document.getElementById('logout-form').submit(); }"><i class="material-icons">input</i>Sign Out
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- #User Info -->
            <!-- Menu -->
            <?php
            $home_active = request()->is('wp/home') ? ' class="active"' : '';
            $op_active = request()->segment(2) == 'objekpajak' ? ' class="active"' : '';
            $op_bphtb_active = (!empty($op_active) && request()->segment(3) == 'bphtb') ? ' class="active"' : '';
            $pb_active = request()->segment(2) == 'pembayaran' ? ' class="active"' : '';
            $pb_bphtb_active = (!empty($pb_active) && request()->segment(3) == 'bphtb') ? ' class="active"' : '';
            $pbbkb_active = request()->is('wp/pbbkb*') ? ' class="active"' : '';
            $pat_active = request()->is('wp/pat*') ? ' class="active"' : '';
            $hotel_active = request()->is('wp/hotel*') ? ' class="active"' : '';
            $restoran_active = request()->is('wp/restoran*') ? ' class="active"' : '';
            $hiburan_active = request()->is('wp/hiburan*') ? ' class="active"' : '';
            $reklame_active = request()->is('wp/reklame*') ? ' class="active"' : '';
            $penerangan_active = request()->is('wp/penerangan*') ? ' class="active"' : '';
            $parkir_active = request()->is('wp/parkir*') ? ' class="active"' : '';
            $bphtb_active = request()->is('wp/bphtb*') ? ' class="active"' : '';
            $pbb_active = request()->is('wp/pbb*') ? ' class="active"' : '';
            $pkb_active = request()->is('wp/pkb*') ? ' class="active"' : '';
            ?>
            <div class="menu">
                <ul class="list">
                    <li<?= $home_active ?>>
                        <a href="{{url('wp/home')}}">
                            <i class="fas fa-user"></i>
                            <span>Profil</span>
                        </a>
                    </li>
                    <li<?=$pkb_active?>>
                        <a href="{{url('wp/pkb')}}">
                            <i class="fas fa-motorcycle"></i>
                            <span>PKB</span>
                        </a>
                    </li>
                    <li<?=$pbbkb_active?>>
                        <a href="{{url('wp/pbbkb')}}">
                            <i class="fas fa-gas-pump"></i>
                            <span>PBB-KB</span>
                        </a>
                    </li>
                    <li<?=$pat_active?>>
                        <a href="{{url('wp/pat')}}">
                            <i class="fas fa-tint"></i>
                            <span>PAT</span>
                        </a>
                    </li>
                    <li<?=$hotel_active?>>
                        <a href="{{url('wp/hotel')}}">
                            <i class="fas fa-bed"></i>
                            <span>Hotel</span>
                        </a>
                    </li>
                    <li<?=$restoran_active?>>
                        <a href="{{url('wp/restoran')}}">
                            <i class="fas fa-utensils"></i>
                            <span>Restoran</span>
                        </a>
                    </li>
                    <li<?=$hiburan_active?>>
                        <a href="{{url('wp/hiburan')}}">
                            <i class="fas fa-dharmachakra"></i>
                            <span>Hiburan</span>
                        </a>
                    </li>
                    <li<?=$reklame_active?>>
                        <a href="{{url('wp/reklame')}}">
                            <i class="fas fa-images"></i>
                            <span>Reklame</span>
                        </a>
                    </li>
                    <li<?=$penerangan_active?>>
                        <a href="{{url('wp/penerangan')}}">
                            <i class="fas fa-lightbulb"></i>
                            <span>Penerangan Jalan</span>
                        </a>
                    </li>
                    <li<?=$parkir_active?>>
                        <a href="{{url('wp/parkir')}}">
                            <i class="fab fa-product-hunt"></i>
                            <span>Parkir</span>
                        </a>
                    </li>
                    <li<?=$bphtb_active?>>
                        <a href="{{url('wp/bphtb')}}">
                            <i class="fas fa-building"></i>
                            <span>BPHTB</span>
                        </a>
                    </li>
                    <li<?=$pbb_active?>>
                        <a href="{{url('wp/pbb')}}">
                            <i class="fas fa-home"></i>
                            <span>PBB</span>
                        </a>
                    </li>
                </ul>
            </div>
            <!-- #Menu -->
            <!-- Footer -->
            <div class="legal">
                <div class="copyright">
                    &copy; 2019 <a href="javascript:void(0);">Bapenda</a> - DKI Jakarta.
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
                @yield('title')
            </div>
            @yield('content')
            @include('components/footer')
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

    <!-- SweetAlert Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/sweetalert/sweetalert.min.js') }}"></script>

    <!-- Demo Js -->
    <script src="{{asset('template/adminbsb')}}/js/demo.js"></script>
    <script src="{{asset('template/adminbsb')}}/js/admin3.js"></script>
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
