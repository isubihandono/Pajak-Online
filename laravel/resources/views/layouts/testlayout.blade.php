<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Pajak Online | Badan Pendapatan Daerah - DKI Jakarta</title>
    <!-- Favicon-->
    <link rel="icon" href="{{asset('images')}}/icon.jpg" type="image/x-icon">

    <!-- Font Awesome  -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">

    <!-- Bootstrap Select Css -->
    <link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />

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
    @stack('style')

    <!-- Font Css -->
    <link href="{{asset('ext/font')}}/font.css" rel="stylesheet">

    <!-- Custom Css -->
    <link href="{{asset('template/adminbsb')}}/css/style2.css" rel="stylesheet">

    <!-- AdminBSB Themes. You can choose a theme from css/themes instead of get all themes -->
    <link href="{{asset('template/adminbsb')}}/css/themes/all-themes.css" rel="stylesheet" />

    <style media="screen">
        @media screen and (max-width: 768px) {
            #keyboard-arrow-down
             {
                position: absolute !important;
                top: 0 !important;
                left: 90% !important;
            }

            #user-name {
                position: absolute;
                left: 75% !important;
                top: 40%;
            }

            #user-ava {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                position: absolute;
                top: 25%;
                left: 65% !important;
            }
        }

        #user-name {
            position: absolute;
            left: 90%;
            top: 40%;
            cursor: pointer;-
        }

        #user-ava {
            width: 40px;
            height: 40px;
            cursor: pointer;
            border-radius: 50%;
            position: absolute;
            top: 25%;
            left: 86%;
        }

        .sidebar .user-info {
            padding: 13px 15px 12px 15px;
            white-space: nowrap;
            position: relative;
            /* border-bottom: 1px solid #e9e9e9; */
            border: none !important;
            /* background: none !important;
            height: 0 !important; */
            background: url(../images/user-img-background.jpg) no-repeat;
            height: 135px;
        }

        .sidebar .menu .list a span {
            margin: 18px 0 0 5px ;
        }

        .sidebar {
            width: 250px;
        }

        .sidebar .menu .list a {
            padding: 3px;
            margin-left: 0;
        }

        .menu ul li {
            margin-bottom: 0;
            margin-left: 8px;
        }

        .menu ul li.active {
            border-top: 7px solid white;
            border-left: 7px solid #f47b70;
            border-bottom: 7px solid white;
            color: #f47b70;
            font-weight: bold;
            margin: 0;
            padding: 0;
        }

        .menu ul li span.active {
            color: #f47b70;
        }

        .menu ul li i {
            margin-top: 20px;
            margin-left: 25px;
        }

        .info-container {
            margin-top: 15px;
        }
    </style>

</head>

<body class="theme-red ls-closed" style="background-image: linear-gradient(133deg, #fb917e, #209ed2 49%, #a1ddbb); background-repeat: no-repeat;">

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
    {{-- <div class="overlay"></div> --}}
    <!-- #END# Overlay For Sidebars -->
    <!-- Top Bar -->
    <nav class="navbar bg-white">
        <div class="container-fluid">

            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a href="javascript:void(0);" class="bars col-grey"></a>
                <a class="navbar-brand col-blue-grey" href="{{url('/')}}">
                <img src="{{asset('images/logo_adb.png')}}" style="height:35px;margin-top:-10px;display:inline-block;" alt="Logo" id="fit_logo" /></a>
            </div>

            <span  data-toggle="dropdown" id="user-name" class="col-grey"> John Doe </span>
            <i  data-toggle="dropdown" id="keyboard-arrow-down" class="material-icons col-grey pull-right" style="margin-top: 26px; cursor: pointer; margin-right: 30px;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">keyboard_arrow_down</i>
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
    </nav>
    <!-- #Top Bar -->

    <section>

        <!-- Left Sidebar -->
        <aside id="leftsidebar" class="sidebar">
            <!-- User Info -->
            <div class="user-info" style="background-image: url('{{asset('images/login.png')}}'); height: 100px; background-size: cover;">
                <div class="info-container">
                    <div class="name" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="text-shadow: 2px 2px 2px black;">John Doe</div>
                    <div class="email" style="text-shadow: 2px 2px 2px black;">johndoe@gmail.com</div>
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

            <div class="menu">
                <ul class="list">
                    <div class="header" style="padding: 10px; font-weight: normal; font-size: 16px; margin-bottom: 15px; letter-spacing: 1px; background: red; text-align: center; background: #f47b70; color: #fff;"> Info Pajak </div>
                    <li role="presentation" class="active"><a href="#pbbkb" role="tab" data-toggle="tab"><i class="fas fa-gas-pump"></i><span class="active"> PBB-KB </span></a></li>
                    <li role="presentation"><a href="#pat" role="tab" data-toggle="tab"><i class="fas fa-tint"></i> <span> PAT </span></a></li>
                    <li role="presentation"><a href="#hotel" role="tab" data-toggle="tab"><i class="fas fa-bed"></i> <span> Hotel </span> </a></li>
                    <li role="presentation"><a href="#restoran" role="tab" data-toggle="tab"><i class="fas fa-utensils"></i> <span> Restoran </span> </a></li>
                    <li role="presentation"><a href="#hiburan" role="tab" data-toggle="tab"><i class="fas fa-dharmachakra"></i> <span> Hiburan </span> </a></li>
                    <li role="presentation"><a href="#pajak-penerangan" role="tab" data-toggle="tab"><i class="fas fa-lightbulb"></i> <span> Pajak Penerangan </span> </a></li>
                    <li role="presentation"><a href="#parkir" role="tab" data-toggle="tab"><i class="fab fa-product-hunt"></i> <span> Parkir </span> </a></li>
                    <li role="presentation"><a href="#pbb" role="tab" data-toggle="tab"><i class="fas fa-home"></i> <span> PBB </span> </a></li>

                </ul>
            </div>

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
    <script src="{{asset('template/adminbsb')}}/js/admin2.js"></script>

    <!-- Select Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>

    @stack('script')
</body>

</html>
