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
    <link href="{{ asset('template/toastr/build/toastr.min.css') }}" rel="stylesheet" />
    @stack('style')

    <!-- Font Css -->
    <link href="{{asset('ext/font')}}/font.css" rel="stylesheet">

    <!-- Custom Css -->
    <link href="{{asset('template/adminbsb')}}/css/style3.css" rel="stylesheet">

    <!-- AdminBSB Themes. You can choose a theme from css/themes instead of get all themes -->
    <link href="{{asset('template/adminbsb')}}/css/themes/all-themes.css" rel="stylesheet" />

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"
    integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A=="
    crossorigin=""/>

    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"
    integrity="sha512-XQoYMqMTK8LvdxXYG3nZ448hOEQiglfqkJs1NOQV44cWnUrBc8PkAOcXy20w0vlaXaVUearIOBhiXZ5V3ynxwA=="
    crossorigin=""></script>

    <style type="text/css">
        .formattedNumberField {text-align: right;}

        #mapid { height: 180px; }

        .menu ul li {
            /border-top: 7px solid white;/
            /border-left: 7px solid white;/
            /border-bottom: 7px solid white;/
            font-weight: bold;
            margin: 0;
            padding: 7px 0;
            border-radius: 30px 0 0 30px;
        }
        .menu ul li.active {
            /* /border-left: 7px solid #2196F3;/ */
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


        .bootstrap-select .bs-searchbox .form-control{
            margin-left:0px;
            padding-left:35px;
        }

        .dropbtn {
        background-color: #0eb3f0;
        color: white;
        padding-top: 15px;
        padding-left: 14px;
        font-size: 16px;
        border: none;
        }






        .dropdown {
        position: relative;
        display: inline-block;
        }

        .dropdown-content {
        display: none;
        position: absolute;
        background-color: #0eb3f0;
        min-width: 260px;
        /* box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2); */
        z-index: 1;
        }

        .dropdown-content a {
        color: black;
        /* padding: 12px 16px; */
        text-decoration: none;
        display: block;
        }

        .down i{
        transform:rotate(90deg);
        }
        .dropdown-content a:hover {background-color: #0eb3f0;}

        /* .dropdown:hover .dropdown-content {display: block;} */

        .dropdown:hover .dropbtn {background-color: #0eb3f0;}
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
    <nav class="navbar bg-white hidden-lg hidden-md">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="bars col-blue-grey"></a>
                <a class="navbar-brand col-blue-grey" href="{{url('/wp/home')}}">
                    <img src="{{ asset('assets/LOGO BAPENDA-01.png') }}" style="height:55px;margin-top:-20px;display:inline-block;" alt="Logo" id="fit_logo" /></a>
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
        $unreadMessageCounter = $user ? $user->unreadMessageCounter() : 0;

        use App\Model\SurveiLayanan;
        $survei = SurveiLayanan::getActive();
        $survei_link = $survei->link ?? "#";

    ?>
    <section>
        <!-- Left Sidebar -->
        <aside id="leftsidebar" class="sidebar">
            <!-- User Info -->
            <div class="user-info">
                <div class="info-container hidden-sm hidden-xs">
                    <img src="{{ asset('assets/bprd_logo_white.png') }}" style="height: 90px;">
                </div>
                <div class="signout" style="bottom:3px">
                    <a href="javascript:void(0);" onclick="keluar();">
                        <i class="fas fa-sign-out-alt font-18"></i>
                        <span class="font-14">Keluar</span>
                    </a>
                </div>
            </div>
            <!-- #User Info -->
            <!-- Menu -->
            <?php
            $home_active = request()->is('wp/home') ? ' class="active"' : '' ;
            $msg_active = request()->is('wp/messaging*') ? ' class="active"' : '';
            $op_active = request()->segment(2) == 'objekpajak' ? ' class="active"' : '';
            $op_bphtb_active = (!empty($op_active) && request()->segment(3) == 'bphtb') ? ' class="active"' : '';
            $pb_active = request()->segment(2) == 'pembayaran' ? ' class="active"' : '';
            $pb_bphtb_active = (!empty($pb_active) && request()->segment(3) == 'bphtb') ? ' class="active"' : '';
            $op_v2_active = request()->segment(2) == 'objekpajak' ? ' class="active"' : '';
            $op_bphtb_v2_active = (!empty($op_v2_active) && request()->segment(3) == 'bphtb') ? ' class="active"' : '';
            $pb_v2_active = request()->segment(2) == 'pembayaran' ? ' class="active"' : '';
            $pb_bphtb_v2_active = (!empty($pb_v2_active) && request()->segment(3) == 'bphtb') ? ' class="active"' : '';
            $pbbkb_active = request()->is('wp/pbbkb*') ? ' class="active"' : '';
            $pat_active = request()->is('wp/pat*') ? ' class="active"' : '';
            $hotel_active = request()->is('wp/hotel*') ? ' class="active"' : '' ;
            $restoran_active = request()->is('wp/restoran*') ? ' class="active"' : '';
            $hiburan_active = request()->is('wp/hiburan*') ? ' class="active"' : '';
            $reklame_active = request()->is('wp/reklame*') ? ' class="active"' : '';
            $penerangan_active = request()->is('wp/penerangan*') ? ' class="active"' : '';
            $parkir_active = request()->is('wp/parkir*') ? ' class="active"' : '';
            $retribusi_active = request()->is('wp/retribusi*') ? ' class="active"' : '';
            //pkb active
            if(request()->is('wp/pkb*')){

                $dropdown           =  'class="dropbtn down"';
                $dropdown_content   = 'display:block';

            }else if (request()->is('wp/pat*')){
                $dropdown           =  'class="dropbtn down"';
                $dropdown_content   = 'display:block';

            }else if (request()->is('wp/hotel*')){
                $dropdown           =  'class="dropbtn down"';
                $dropdown_content   = 'display:block';

            } else if (request()->is('wp/restoran*')){
                $dropdown           =  'class="dropbtn down"';
                $dropdown_content   = 'display:block';

            }else if (request()->is('wp/hiburan*')){
                $dropdown           =  'class="dropbtn down"';
                $dropdown_content   = 'display:block';

            }else if (request()->is('wp/penerangan*')){
                $dropdown           =  'class="dropbtn down"';
                $dropdown_content   = 'display:block';

            }else if (request()->is('wp/parkir*')){
                $dropdown           =  'class="dropbtn down"';
                $dropdown_content   = 'display:block';

            }else if (request()->is('wp/pbb*')){
                $dropdown           =  'class="dropbtn down"';
                $dropdown_content   = 'display:block';

            }else if (request()->is('wp/objekpajak/bphtbnew*')){
                $dropdown           =  'class="dropbtn down"';
                $dropdown_content   = 'display:block';

            }else if (request()->is('wp/reklame*')){
                $dropdown           =  'class="dropbtn down"';
                $dropdown_content   = 'display:block';
            }else{
                $dropdown           =  'class="dropbtn"';
                $dropdown_content   = 'display:none';
            }

            //reklame active
            //$dropdown = request()->is('wp/reklame*') ? 'class="dropbtn down"' : 'class="dropbtn"';
            //$dropdown_content = request()->is('wp/reklame*') ? 'display:block' : 'display:none';





            // $bphtb_active = request()->is('wp/bphtb*') ? ' class="active"' : '';
            $bphtb_active = (request()->is('wp/objekpajak/bphtbnew*') || !(request()->is('wp/home*') || request()->is('wp/messaging*')
            || request()->is('wp/pelunasan_bertahap*') || request()->is('wp/pelayanan*') || request()->is('esppt/invoice*') || request()->is('wp/pkb*')
            || request()->is('wp/pbb*') || request()->is('wp/pat*') || request()->is('wp/objekpajak/bphtbv2*') || request()->is('wp/hotel*') || request()->is('wp/restoran*') || request()->is('wp/hiburan*')
            || request()->is('wp/reklame*') || request()->is('wp/retribusi*') || request()->is('wp/penerangan*') || request()->is('wp/parkir*'))) ? ' class="active"' : '';
            $bphtb_v2_active = (request()->is('wp/objekpajak/bphtbv2*') || !(request()->is('wp/home*') || request()->is('wp/messaging*')
            || request()->is('wp/pelunasan_bertahap*') || request()->is('wp/pelayanan*') || request()->is('esppt/invoice*') || request()->is('wp/pkb*')
            || request()->is('wp/pbb*') || request()->is('wp/pat*') || request()->is('wp/objekpajak/bphtbnew*') || request()->is('wp/hotel*') || request()->is('wp/restoran*') || request()->is('wp/hiburan*')
            || request()->is('wp/reklame*') || request()->is('wp/retribusi*') || request()->is('wp/penerangan*') || request()->is('wp/parkir*'))) ? ' class="active"' : '';
            $pbb_active = (request()->is('wp/pbb*') && !(request()->is('wp/pbbkb*'))) ? ' class="active"' : '';
            $pkb_active = request()->is('wp/pkb*') ? ' class="active"' : '';
            $pelayanan_active = request()->is('wp/pelayanan*') ? ' class="active"' : '';
            $tunggakan_pbb_active = request()->is('esppt/informasi_sppt') ? ' class="active"' : '';
            $kode_bayar = request()->is('esppt/invoice*') ? ' class="active"' : '';
            // pelunasan bertahap
            $pelunasan_active = request()->is('wp/pelunasan_bertahap*') ? ' class="active"' : '';
            $virtual_account_active = request()->is('wp/virtual-account') ? ' class="active"' : '';

            ?>
            <div class="menu">
                <ul class="list">
                    <li<?= $msg_active ?>>
                        <a target="_blank" href="{{$survei_link}}">
                            <i class="fas fa-poll"></i>
                            <span style="margin-top: 0; margin-bottom: 0">Survei Kepuasan Pelayanan</span>
                        </a>
                    </li>
                    <li<?= $msg_active ?>>
                        <a href="{{url('wp/messaging')}}">
                            <i class="fas fa-comments"></i>
                            <span style="margin-top: 0; margin-bottom: 0">Pesan Layanan <span class="badge" style="color:white" id="unreadMessage">{{ $unreadMessageCounter }}</span></span>
                        </a>
                    </li>
                @if(Session::has('pln'))
                    @if(Session::get('pln') == '1')
                        <li<?= $home_active ?>>
                            <a href="{{url('wp/home')}}">
                                <i class="fas fa-user"></i>
                                <span>Profil</span>
                            </a>
                        </li>
                        <li<?=$penerangan_active?>>
                            <a href="{{url('wp/penerangan')}}">
                                <i class="fas fa-lightbulb"></i>
                                <span>PBJT Jasa Tenaga Listrik</span>
                            </a>
                        </li>
                    @endif
                @else
                    <li<?= $home_active ?>>
                        <a href="{{url('wp/home')}}">
                            <i class="fas fa-user"></i>
                            <span>Profil</span>
                        </a>
                    </li>



                    <div class="dropdown">
                        <button <?=$dropdown;?>>
                        <img style="width:23px;" src="{{ asset('template/adminbsb/images/tax.png') }}" >
                        &nbsp;&nbsp;<span style="font-weight:bold; font-size:14px;">Jenis Pajak</span >  <i class="fas fa-caret-right"></i></button>
                        <div  class="dropdown-content" style="<?=$dropdown_content;?>;margin-left:7px">



                    <li<?=$pkb_active?>>
                        <a href="{{url('wp/pkb')}}">
                            <i class="fas fa-motorcycle"></i>
                            <span>PKB</span>
                        </a>
                    </li>

                    <li<?=$pbb_active?>>
                        <a href="{{url('wp/pbb')}}">
                            <i class="fas fa-home"></i>
                            <span>PBB</span>
                        </a>
                    </li>

                    <!-- <li<?=$bphtb_active?>> -->
                        <!-- <a href="{{url('wp/bphtb')}}"> -->
                        <!-- <a href="{{url('wp/objekpajak/bphtbnew')}}">
                            <i class="fas fa-building"></i> -->
                            <!-- <span>BPHTB <sup class="col-green font-italic">beta</sup></span> -->
                            <!-- <span>BPHTB </span>
                        </a>
                    </li> -->

                    <li<?=$bphtb_v2_active?>>
                        <!-- <a href="{{url('wp/bphtb')}}"> -->
                        <a href="{{url('wp/objekpajak/bphtbv2')}}">
                            <i class="fas fa-building"></i>
                            <!-- <span>BPHTB <sup class="col-green font-italic">beta</sup></span> -->
                            <span>BPHTB</span>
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
                            <span>PBJT Jasa Perhotelan</span>
                        </a>
                    </li>

                    <li<?=$restoran_active?>>
                        <a href="{{url('wp/restoran')}}">
                            <i class="fas fa-utensils"></i>
                            <span>PBJT Jasa Makanan/Minuman</span>
                        </a>
                    </li>

                    <li<?=$hiburan_active?>>
                        <a href="{{url('wp/hiburan')}}">
                            <i class="fas fa-dharmachakra"></i>
                            <span>PBJT Jasa Kesenian dan Hiburan</span>
                        </a>
                    </li>

                    <li<?=$reklame_active?>>
                        <a href="{{url('wp/reklame')}}">
                            <i class="fas fa-images"></i>
                            <span>Pajak Reklame</span>
                        </a>
                    </li>

                    <li<?=$penerangan_active?>>
                        <a href="{{url('wp/penerangan')}}">
                            <i class="fas fa-lightbulb"></i>
                            <span>PBJT Jasa Tenaga Listrik</span>
                        </a>
                    </li>

                    <li<?=$parkir_active?>>
                        <a href="{{url('wp/parkir')}}">
                            <i class="fab fa-product-hunt"></i>
                            <span>PBJT Jasa Parkir</span>
                        </a>
                    </li>
    </div>
    </div>

                    <li<?= $pelunasan_active ?>>
                        <a href="{{url('wp/pelunasan_bertahap')}}">
                        <i class="fas fa-clipboard-list"></i>
                            <span>Angsuran (Insentif Fiskal)</span>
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

                    <li<?=$virtual_account_active?> >
                        <a href="{{url('wp/virtual-account')}}">
                        <i class="fas fa-barcode"></i>
                            <span>Virtual Account</span>
                        </a>
                    </li>

                    <li<?=$kode_bayar?>>
                        <a href="{{url('esppt/invoice')}}">
                        <i class="fas fa-money-bill-wave"></i>
                            <span>Membuat Kode Bayar</span>
                        </a>
                    </li>

                    <li<?=$retribusi_active?>>
                        <a href="{{url('wp/retribusi')}}">
                            <i class="fas fa-bars"></i>
                            <span>Retribusi</span>
                        </a>
                    </li>


                @endif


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
        function formatNumber(n) {
        // format number 1000000 to 1,234,567
        return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ".")
        }

        function formatCurrency(input, blur) {

            // get input value
            var input_val = input.val();

            // don't validate empty input
            if (input_val === "") { return; }

            // original length
            var original_len = input_val.length;

            // initial caret position
            var caret_pos = input.prop("selectionStart");

            // check for decimal
            if (input_val.indexOf(",") >= 0) {

                // get position of first decimal
                // this prevents multiple decimals from
                // being entered
                var decimal_pos = input_val.indexOf(",");

                // split number by decimal point
                var left_side = input_val.substring(0, decimal_pos);
                var right_side = input_val.substring(decimal_pos);

                // add commas to left side of number
                left_side = formatNumber(left_side);

                // validate right side
                right_side = formatNumber(right_side);

                // On blur make sure 2 numbers after decimal
                if (blur === "blur") {
                right_side += "00";
                }

                // Limit decimal to only 2 digits
                right_side = right_side.substring(0, 2);

                // join number by .
                input_val = left_side + "," + right_side;

            } else {
                // no decimal entered
                // add commas to number
                // remove all non-digits
                input_val = formatNumber(input_val);
                input_val = input_val;

                // final formatting
                if (blur === "blur") {
                input_val += ",00";
                }
            }

            // send updated string to input
            input.val(input_val);

            // put caret back in the right position
            var updated_len = input_val.length;
            caret_pos = updated_len - original_len + caret_pos;
            input[0].setSelectionRange(caret_pos, caret_pos);
        }

        function currency(n) {
            return n.toLocaleString("id-ID",{ minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function replaceCurrency(n) {
            if(n){
                return n.replace(/\./g, '').replace(/,/g, '.');
            }
        }

        //$('.datepicker').datepicker({ dateFormat: 'dd-mm-yy' });
        // $('.readonly').attr('readonly',true);

        $('.text_number').bind('keydown keypress', function(event) {
            // console.log(event.which);
            var keyNumber = [191,47,8, 44, 46, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 96, 97, 98, 99, 100, 101, 102, 103, 104, 105, 188, 190];
            if (!keyNumber.includes(event.which)) {
                event.preventDefault();
            }
        });

        $(".formattedNumberField").on({
                keyup: function() {
                    formatCurrency($(this));
                    document.getElementById($(this).attr('id')).dispatchEvent(new Event('input'));
                },
                blur: function() {
                    formatCurrency($(this), "blur");
                    document.getElementById($(this).attr('id')).dispatchEvent(new Event('input'));
                }
        });

        $(".only-number").on("keypress keyup blur", function (event) {
            $(this).val(
                $(this)
                .val()
                .replace(/[^\d.]/ig, "")
            );
            if (!$.inArray(event.which, [44, 46, 188, 190]  ) && (event.which < 48 || event.which > 57)) {
                event.preventDefault();
            }
        });

    </script>
    <!-- Echo JS -->
    <script src="{{asset('template/toastr')}}/build/toastr.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        // Pusher.logToConsole = true;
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

        const isMessagingUrl = @json(request()->is('wp/messaging/*')); // using laravel helper
        Echo.private('App.User.{{ auth()->user()->userid }}')
        .listen('SendWPChat', (res) => {
            console.log('listen wp chat');
            var audio = new Audio('{{ asset("asset/template/notification.mp3")}}');
            audio.play();
            if(isMessagingUrl) return;
            console.log(res);
            toastr.info('Anda mendapatkan pesan masuk, mohon di periksa!');
            $('#unreadMessage').html(parseInt($('#unreadMessage').html()) + 1);
        });

        // var webSocket = new WebSocket('ws://localhost:6001/app/735566');

        // webSocket.onerror = function(event) {
        //     // onError(event)
        //     console.log('got error');
        //     console.log(event);

        // };

        // webSocket.onopen = function(event) {
        //     console.log('connected');
        //     console.log(event);
        // };
        // Echo.channel('konsultasi')
        // .listen('kantor.{{ auth()->user()->id }}', (e) => {
        //     console.log(e.data);
        // });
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


<script >
    var url_base = "{{ url('/') }}";
$(document).ready(function(){
    $(".dropbtn").trigger('click');


    $(".dropbtn").click(function(){
        $(this).toggleClass('down');
        if($(this).hasClass('dropbtn down')){
            $(".dropdown-content").css('display','block');
        }else {
            $(".dropdown-content").css('display','none');
        }

    });

})
</script>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-B822W74BL8"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-B822W74BL8');
</script>
    @stack('script')

</body>

</html>
