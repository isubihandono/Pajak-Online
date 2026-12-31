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
                <form id="logout-form" action="{{ route('ppat.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    </nav>
    <!-- #Top Bar -->
    <?php
        $user = Auth::guard('web_ppat')->User();
        $unreadMessageCounter = $user ? $user->unreadMessageCounter() : 0;
    ?>
    <section>
        <!-- Left Sidebar -->
        <aside id="leftsidebar" class="sidebar">
            <!-- User Info -->
            <div class="user-info">
                <div class="info-container hidden-sm hidden-xs">
                    <img src="{{ asset('assets/logo_white.png') }}" style="height: 60px;">
                </div>
                <div class="signout">
                    <a href="javascript:void(0);" onclick="keluar();">
                        <i class="fas fa-sign-out-alt font-18"></i>
                        <span class="font-14">Keluar</span>
                    </a>
                </div>
            </div>
            <!-- #User Info -->
            <!-- #User Info -->
            <?php
            $home_active = request()->is('ppat') ? ' class="active"' : '';
            $op_active = request()->segment(2) == 'objekpajak' || request()->segment(2) == 'pelayanan' ? ' class="active"' : '';
            $pl_active = request()->segment(2) == 'pelayanan' ? ' class="active"' : '';
            $pbb_active = request()->segment(2) == 'pbb' ? ' class="active"' : '';
            $pb_active = request()->segment(2) == 'pembayaran' ? ' class="active"' : '';
            $lb_active = request()->segment(2) == 'laporan' ? ' class="active"' : '';
            $msg_active = request()->is('ppat/messaging*') ? ' class="active"' : '';

            if(request()->is('ppat/pbb*')){
                $dropdown           =  'class="dropbtn down"';
                $dropdown_content   = 'display:block';
            }else if (request()->is('ppat/objekpajak*')){
                $dropdown           =  'class="dropbtn down"';
                $dropdown_content   = 'display:block';
            }else{
                $dropdown           =  'class="dropbtn"';
                $dropdown_content   = 'display:none';
            }

            $bphtb_v2_active = (request()->is('ppat/objekpajak/bphtbv2*')) ? ' class="active"' : '';
            ?>
            <!-- Menu -->
            <div class="menu">
                <ul class="list">
                    <li<?= $msg_active ?>>
                        <a href="{{url('ppat/messaging')}}">
                            <i class="fas fa-comments"></i>
                            <span style="margin-top: 0; margin-bottom: 0">Pesan Layanan <span class="badge" style="color:white">{{ $unreadMessageCounter }}</span></span>
                        </a>
                    </li>
                    <li<?= $home_active ?>>
                        <a href="{{url('wp/home')}}">
                            <i class="fas fa-user"></i>
                            <span>Profil</span>
                        </a>
                    </li>

                    <!--
                    <li>
                        <a href="javascript:void(0);" class="menu-toggle">
                        <i class="material-icons">assignment</i>
                            <span>BPHTB</span>
                        </a>
                        <ul class="ml-menu">
                            <li<?= $op_active?>>
                                <a href="{{url('ppat/objekpajak/bphtb')}}">
                                    <i class="fas fa-building"></i>
                                    <span>Pajak BPHTB</span>
                                </a>
                            </li>

                            <li<?= $pl_active?>>
                                <a href="{{url('ppat/pelayanan')}}">
                                    <i class="fas fa-comments"></i>
                                    <span>Pelayanan BPHTB</span>
                                </a>
                            </li>

                        </ul>
                    </li>



                    
                    
                     <li<?=$pl_active?>>
                        <a href="{{url('ppat/pelayanan')}}">
                            <i class="fas fa-comments"></i>
                            <span>Pelayanan BPHTB</span>
                        </a>
                    </li>
                      -->
                      <li hidden="true" <?=$pb_active?>>
                        <a href="{{ url('ppat/pembayaran/bphtb') }}">
                            <i class="fas fa-hand-holding-usd"></i>
                            <span>Pembayaran</span>
                        </a>
                    </li>

                    <li<?=$lb_active?>>
                        <a href="{{ url('ppat/laporan/bphtb') }}">
                            <i class="fas fa-file-alt"></i>
                            <span>Laporan</span>
                        </a>
                    </li>
                      <div class="dropdown">
                        <button <?=$dropdown;?>>
                        <img style="width:23px;" src="{{ asset('template/adminbsb/images/tax.png') }}" >
                        &nbsp;&nbsp;<span style="font-weight:bold; font-size:14px;">Pelayanan</span >  <i class="fas fa-caret-right"></i></button>
                        <div  class="dropdown-content" style="<?=$dropdown_content;?>;margin-left:37px">      
                    <!-- <li<?=$op_active?>>
                        <a href="{{url('ppat/objekpajak/bphtb')}}">
                            <i class="fas fa-building"></i>
                            <span>BPHTB</span>
                        </a>
                    </li> -->

                    <li<?=$op_active?>>
                        <a href="{{url('ppat/objekpajak/bphtbv2')}}">
                            <i class="fas fa-building"></i>
                            <span>BPHTB</span>
                        </a>
                    </li>

                    <li<?=$pbb_active?>>
                        <a href="{{url('ppat/pbb')}}">
                            <i class="fas fa-home"></i>
                            <span>PBB</span>
                        </a>
                    </li>
                </div>
            </div>
                    <!--
                    <li>
                        <a href="pages/changelogs.html">
                            <i class="material-icons">view_list</i>
                            <span>Pelaporan</span>
                        </a>
                    </li> -->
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

        $(document).ready(function(){
        $(".dropbtn").trigger('click');
        
        
            $(".dropbtn").click(function(){
                $(this).toggleClass('down');
                if($(this).hasClass('dropbtn down')){
                    $(".dropdown-content").css('display','block');
                }else {
                    $(".dropdown-content").css('display','none');
                }
        
            })
        })
        </script>
    @stack('script')

</body>

</html>
