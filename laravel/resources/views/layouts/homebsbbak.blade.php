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
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet" type="text/css">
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
    <link href="{{asset('template/adminbsb')}}/css/style3.css" rel="stylesheet">

    <!-- AdminBSB Themes. You can choose a theme from css/themes instead of get all themes -->
    <link href="{{asset('template/adminbsb')}}/css/themes/all-themes.css" rel="stylesheet" />

    <style type="text/css">
        .menu ul li {
            /*border-top: 7px solid white;*/
            /*border-left: 7px solid white;*/
            /*border-bottom: 7px solid white;*/
            font-weight: bold;
            margin: 0;
            padding: 7px 0;
            border-radius: 30px 0 0 30px;
        }
        .menu ul li.active {
            /*border-left: 7px solid #2196F3;*/
            background-color: #f0f5f8 !important;
        }
        .menu ul li a {
            padding: 0px 10px !important;
        }
        .menu ul li a i {
            font-size: 18px;
            padding: 7px 3px;
            width: 30px;
            text-align: center;
            color: #555;
        }
        .signout {
            position: absolute;
            bottom: 10px; 
            left: 10px;
            width: 100%;
        }
        .signout a, .signout a:hover {
            color: #f0f5f8;
            text-decoration: none;
            display: block;
            padding: 10px;
        }
    </style>
</head>
<?php
$user = Auth::User();
?>
<body class="theme-blue ls-closed" style="background-color: #f0f5f8;">
    <!--
    <img src="{{ asset('images/icon/background-top-left.png') }}" alt="" style="position: fixed; top: 5%; width: 200px; left: 5%; z-index: -1;">
    <img src="{{ asset('images/icon/background-top-right.png') }}" alt="" style="position: fixed; top: 10%; width: 200px; right: 0; z-index: -1;">
    <img src="{{ asset('images/icon/background-left-bottom.png') }}" alt="" style="position: fixed; bottom: 0; left: 0; z-index: -1;">
    <img src="{{ asset('images/icon/background-right-bottom.png') }}" alt="" style="position: fixed; bottom: 0; right: 0; z-index: -1;">
    -->

    <!-- Page Loader -->
    <!-- <div class="page-loader-wrapper">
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
    </div> -->
    <!-- #END# Page Loader -->
    <!-- Overlay For Sidebars -->
    <!-- <div class="overlay"></div> -->
    <!-- #END# Overlay For Sidebars -->
    <!-- Top Bar -->
    <nav class="navbar bg-white hidden-lg hidden-md">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="bars col-blue-grey"></a>
                <a class="navbar-brand col-blue-grey" href="{{url('/wp/home')}}">
                    <img src="{{asset('images/logo_bprd.png')}}" style="height:55px;margin-top:-20px;display:inline-block;" alt="Logo" id="fit_logo" /></a>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    </nav>
    <!-- #Top Bar -->
    <?php
        $user = Auth::User();
    ?>
    <section>
        <!-- Left Sidebar -->
        <aside id="leftsidebar" class="sidebar">
            <!-- User Info -->
            <div class="user-info">
                <div class="info-container hidden-sm hidden-xs">
                    <img src="{{ asset('assets/bprd_logo_white.png') }}" style="height: 90px;">
                </div>
                <div class="signout">
                    <a href="javascript:void(0);" onclick="keluar();">
                        <i class="fas fa-sign-out-alt font-18"></i>
                        <span class="font-14">Keluar</span>
                    </a>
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
            $pbb_active = (request()->is('wp/pbb*') && !(request()->is('wp/pbbkb*'))) ? ' class="active"' : '';
            $pkb_active = request()->is('wp/pkb*') ? ' class="active"' : '';
            $pelayanan_active = request()->is('wp/pelayanan*') ? ' class="active"' : '';
            $tunggakan_pbb_active = request()->is('esppt/informasi_sppt') ? ' class="active"' : '';
            $kode_bayar = request()->is('esppt/invoice*') ? ' class="active"' : '';

            ?>
            <div class="menu">
                <ul class="list">
                    
                    <li<?= $home_active ?>>
                        <a href="{{url('wp/home')}}">
                            <i class="fas fa-user"></i>
                            <span>Profil</span>
                        </a>
                    </li>
                    <li<?=$pelayanan_active?>>
                        <a href="{{url('wp/pelayanan')}}">
                            <i class="fas fa-comments"></i>
                            <span>Pelayanan</span>
                        </a>
                    </li>

                    <li<?=$tunggakan_pbb_active?>>
                        <a href="{{url('esppt/informasi_sppt')}}" target="_blank">
                            <i class="fas fa-receipt"></i>
                            <span>Informasi SPPT PBB</span>
                        </a>
                    </li>
                    
                    <li<?=$kode_bayar?>>
                        <a href="{{url('esppt/invoice')}}">
                        <i class="fas fa-money-bill-wave"></i>
                            <span>Membuat Kode Bayar</span>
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
                            <!-- <span>BPHTB <sup class="col-green font-italic">beta</sup></span> -->
                            <span>BPHTB </span>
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
                    &copy;{{ Date('Y') }} Bapenda - DKI Jakarta.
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
                <div class="row clearfix" style="min-height: 55px;">
                    <div class="col-md-12 m-b-10 hidden-xs hidden-sm">
                        <span class="font-18">Selamat Datang {{ $user->nama }} di Pajak Online</span><br>
                        <span class="font-14">Badan Pendapatan Daerah Pemerintah Provinsi DKI Jakarta </span>
                    </div>
                </div>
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

     <!-- Validation Plugin Js -->
     <script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
    <script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
    
    <!-- SweetAlert Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/sweetalert/sweetalert.min.js') }}"></script>

    <!-- Demo Js -->
    <script src="{{asset('template/adminbsb')}}/js/demo.js"></script>
    <script src="{{asset('template/adminbsb')}}/js/admin3.js"></script>
    <script type="text/javascript">
        function keluar() {
            swal({
                title: "Yakin?",
                text: "Mau Keluar?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Ya",
                cancelButtonText: "Batal",
                showLoaderOnConfirm: true,
                closeOnConfirm: false
            }, function () {
                $('#logout-form').submit();
            });
        }
    </script>
    @stack('script')
</body>

</html>
