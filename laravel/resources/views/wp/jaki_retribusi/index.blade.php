<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Retribusi">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="theme-color" content="#0134d4">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <!-- The above 4 meta tags must come first in the head; any other head content must come after these tags -->
    <!-- Title -->
    <title>Retribusi</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com/">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <!-- Favicon -->
    <!-- <link rel="icon" href="{{asset('asset/template/mobile_fix/img/core-img/favicon.ico')}}"> -->
    <link rel="icon" href="{{asset('images')}}/icon.png" type="image/x-icon">

    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{asset('asset/template/mobile_fix/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('asset/template/mobile_fix/css/bootstrap-icons.css')}}">

    <!-- Core Stylesheet -->

    <style>
        #cover {
            text-align: center;
            z-index: 99999999;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            opacity: 0.5;
            background: #C0C0C0;
            display: flex;
            /* display: none; */
        }

        #cover .cover-text {
            left: 50%;
            margin-top: 24%;
            margin-left: 21%;
            z-index: 99999999;
        }

        #loader {
            position: relative;
            left: 45%;
            top: 50%;
            border: 16px solid #f3f3f3;
            border-radius: 50%;
            border-top: 16px solid #0000FF;
            width: 120px;
            height: 120px;
            -webkit-animation: spin 2s linear infinite;
            /* Safari */
            animation: spin 2s linear infinite;

        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }




        @media (min-width: 320px) and (max-width: 738px) {

            #loader {
                width: 20px;
                height: 20px;
            }

            #cover .cover-text {
                z-index: 99999999;
                margin-top: 100%;
                margin-left: 20%;
            }



        }

        .center {
            display: block;
            margin-left: auto;
            margin-right: auto;
            width: 50%;
        }

        /* CSS Untuk Button */
        .btn-load {
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            padding: 8px 16px;
            gap: 8px;

            width: 113.5px;
            height: 37px;
            color: #3D73FF;


            background: #fff;
            border-radius: 10px;
            border-color: #3D73FF;



            flex: none;
            order: 0;
            flex-grow: 1;
        }

        .btn-blue {
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            padding: 8px 16px;
            gap: 8px;
            color: #fff;
            border: 0;
            margin-right: 8px;
            /* margin-top: 16px; */

            width: 150px;
            height: 37px;

            /* Gradient Eret */

            background: linear-gradient(88.73deg, #3D73FF 1.25%, #608CFF 99.18%);
            border-radius: 6px;

            /* Inside auto layout */

            flex: none;
            order: 0;
            flex-grow: 1;

        }

        .btn-green {
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            padding: 8px 16px;
            gap: 8px;
            color: #fff;
            border: 0;
            margin-left: 8px;
            /* margin: 16px; */

            width: 150px;
            height: 37px;

            background: linear-gradient(88.73deg, #43936C 1.25%, #669A81 99.18%);
            border-radius: 8px;

            /* Inside auto layout */

            flex: none;
            order: 0;
            flex-grow: 1;
        }

        #myBtn {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 30px;
            z-index: 99;
            font-size: 18px;
            border: none;
            outline: none;
            /* background-color: red; */
            color: white;
            cursor: pointer;
            padding: 15px;
            opacity: 0.7;
            /* border-radius: 4px; */


            /* flex-direction: column; */
            /* align-items: center; */
            padding: 2.75862px;
            background: #BADBE7;
            border-radius: 137.931px;
        }

        /* CSS Untuk Modal */
        .modal-dialog {
            top: calc(100% - 375px);
            height: 380px;
            margin: 0;
            width: auto;
            max-width: 2000px;
        }

        .modal-content {
            height: 380px;
            width: auto;

        }

        .animate-bottom {
            position: relative;
            animation: animatebottom 0.8s;
        }

        @keyframes animatebottom {
            from {
                bottom: -380px;
                opacity: 0;
            }

            to {
                bottom: 0;
                opacity: 1;
            }
        }

        .responsive-width {
            font-size: 3vw;
        }

    </style>

</head>

<body>
    <div id="cover">
        <div id="loader"></div>
    </div>
    <!-- Preloader -->

    <!-- Internet Connection Status -->
    <!-- # This code for showing internet connection status -->
    <div class="internet-connection-status" id="internetStatus"></div>
    <!-- Header Area -->
    <!-- <div class="header-area" id="headerArea" style="background-color:#608CFF;">
        <div class="container">
            Header Content
            <div class="header-content header-style-five position-relative d-flex align-items-center justify-content-between" style="height:100px">
                Back Button
                 <div class="back-button"><a href="#">
                        <svg class="bi bi-arrow-left-short" width="32" height="32" viewBox="0 0 16 16" fill="#fff" xmlns="http://www.w3.org/2000/svg">
                         <path fill-rule="evenodd" d="M12 8a.5.5 0 0 1-.5.5H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5a.5.5 0 0 1 .5.5z">
                        </path>
                        </svg>
                    </a>
                </div> -->
                <!-- Page Title -->
                <!-- <div class="page-heading">
                    <h6 class="mb-0 text-white responsive-width">Informasi Retribusi</h6>
                </div>
                 Navbar Toggler -->
                <!-- <div class="navbar--toggler" id="affanNavbarToggler" data-bs-toggle="offcanvas" data-bs-target="#affanOffcanvas" aria-controls="affanOffcanvas"><span class="d-block"></span><span class="d-block"></span><span class="d-block"></span></div>
            </div>
        </div>
    </div>  -->
    <!-- # Sidenav Left -->
    <!-- Offcanvas -->
    <div class="offcanvas offcanvas-start" id="affanOffcanvas" data-bs-scroll="true" tabindex="-1" aria-labelledby="affanOffcanvsLabel">
        <button class="btn-close btn-close-white text-reset" type="button" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        <div class="offcanvas-body p-0">
            <!-- Side Nav Wrapper -->
            <div class="sidenav-wrapper">
                <!-- Sidenav Profile -->
                <div class="sidenav-profile bg-gradient">
                    <div class="sidenav-style1"></div>
                    <!-- User Thumbnail -->
                    <div class="user-profile"><img src="{{asset('asset/template/mobile_fix/img/bg-img/2.jpg')}}" alt="">
                    </div>
                    <!-- User Info -->
                    <div class="user-info">
                        <h6 class="user-name mb-0">Retribusi</h6><span>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="page-content-wrapper py-3">

        <div class="container" style="margin-bottom:16px;">
            <!-- Checkout Wrapper -->
            <div class="checkout-wrapper-area">
                <div class="card">
                    <div class="card-body checkout-form">
                        <h6 class="mb-3">Cari Tagihan Retribusi</h6>
                        <form>
                            <div class="form-group">
                                <input class="form-control mb-3" type="number" id="nik" placeholder="Masukan NIK / NPWP">
                            </div>
                            <button class="btn-blue mt-3 w-100" id="cari" type="submit" style="margin-bottom:20px;">Cari</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="container" style="margin-bottom: 16px;">
                <div class="d-flex flex-row">
                    <div class="col">
                        <p style="text-align:center ; margin-bottom:0px;">Status</p>
                        <select class="form-select" id="status"></select>
                    </div>
                    <div class="col">
                        <p style="text-align:center ; margin-bottom:0px;">Tahun Terbit</p>
                        <select class="form-select" id="tahun">
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div id="showhapus">
                <div class="container responsive-width" id="show" style="margin-bottom:30px;"></div>
            </div>
            <div id="tahunhapus">
                <div class="container responsive-width" id="tahuna" style="margin-bottom:30px;"></div>
            </div>
            <div id="statushapus">
                <div class="container responsive-width" id="statusa" style="margin-bottom:30px;"></div>
                <button onclick="topFunction()" id="myBtn" title="Go to top"><img src="{{asset('asset/template/mobile_fix/img/new-img/arrow.svg')}}" class="img-fluid" alt="Responsive image"></button>
            </div>
        </div>
        <div class="container" style="margin-bottom:30px;">
            <div class="d-flex flex-row">
                <div class="modal" tabindex="-1" id="modal_kosong" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content animate-bottom">
                            <div class="modal-body">
                                <img src="{{asset('asset/template/mobile_fix/img/new-img/tidakditemukan.svg')}}" width="269" height="200" style="text-align:center" class="center">
                                <h5 class="text-secondary" style="text-align:center" style="margin-top: 24px">Data Kosong</h5>
                                <p class="text-secondary" style="text-align:center">Silahkan mengisi kembali NIK / NPWP</p>
                                <div class="center">
                                    <button type="button" id="close_kosong" class="btn-blue mt-3 w-100" class="center" style="margin:0%;" style="margin-top:24px" data-dismiss="modal">Ya, Mengerti</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal" tabindex="-1" id="modal_salah" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content animate-bottom">
                            <div class="modal-body">
                                <img src="{{asset('asset/template/mobile_fix/img/new-img/tidakada.svg')}}" width="269" height="200" class="center" style="text-align:center">
                                <h5 class="text-secondary" style="text-align:center">Data Tidak Ditemukan</h5>
                                <p class="text-secondary" style="text-align:center">Silahkan periksa kembali kesesuaian NIK / NPWP</p>
                                <div class="center">
                                    <button type="button" id="close_salah" class="btn-blue mt-3 w-100" style="margin:0%;" style="margin-left:300px" data-dismiss="modal">Ya, Mengerti</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal" tabindex="-1" id="modal_tidakditemukan" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content animate-bottom">
                            <div class="modal-body">
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src="{{asset('asset/template/mobile_fix/img/new-img/tidakada.svg')}}" class="img-fluid" alt="Responsive image" style="margin-bottom: 24px ;">
                                <h5 class="text-secondary">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Data Tidak Ditemukan</h5>
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <button type="button" id="0" class="btn btn-primary btn-md" style="margin:0%;" style="margin-left:300px" data-dismiss="modal">Ya, Mengerti</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- All JavaScript Files -->
        <script src="{{asset('template/adminbsb/plugins/jquery/jquery.min.js')}}"></script>
        <script src="{{asset('asset/template/mobile_fix/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{asset('asset/template/mobile_fix/js/btnloadmore.js')}}"></script>
        <script src="{{asset('asset/template/mobile_fix/js/loader.js')}}"></script>


        <script type="text/javascript">
            $("#cover").hide();
            let mybutton = document.getElementById("myBtn");
            window.onscroll = function() {
                scrollFunction()
            };

            function scrollFunction() {
                if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                    mybutton.style.display = "block";
                } else {
                    mybutton.style.display = "none";
                }
            }

            function topFunction() {
                document.body.scrollTop = 0;
                document.documentElement.scrollTop = 0;
            }

            // AmagiLoader.show();
            // setTimeout(() => {
            //     AmagiLoader.hide();
            // }, 3000);

            function getUnique(array) {
                var uniqueArray = [];

                // Loop through array values
                for (i = 0; i < array.length; i++) {
                    if (uniqueArray.indexOf(array[i]) === -1) {
                        uniqueArray.push(array[i]);
                    }
                }
                return uniqueArray;
            }

            $(document).ready(function() {
                $("#cover").hide();
                var nik = '{{$data_nik}}'
                $("#nik").val(nik);
                if (nik.length == '') {

                } else {
                    get_data(nik);
                }
                $("#cari").click(function(e) {
                    $("#cover").show();
                    e.preventDefault();
                    $('.btn-loadmore').remove();
                    var inpnik = $("#nik").val();
                    if (inpnik.length == '') {
                        $("#modal_kosong").modal("show");
                        $("#cover").hide()

                    } else {
                        storeLogSearch(inpnik);
                        get_data(inpnik);
                    }
                    // AmagiLoader.show();
                    // setTimeout(() => {
                    //     AmagiLoader.hide();
                    // }, 3000);
                    // $("#cover").show();


                });

                $("#tahun").change(function(e) {
                    $("#cover").show();
                    e.preventDefault();
                    $('.btn-loadmore').remove();
                    var nik = $("#nik").val();
                    $("#nik").val(nik);
                    var inptahun = $("#tahun").val();
                    if (inptahun == ('Semua')) {
                        get_data(nik);
                    } else {
                        get_tahun(nik, inptahun);
                    }
                    // console.log(inptahun);
                    // AmagiLoader.show();
                    // setTimeout(() => {
                    //     AmagiLoader.hide();
                    // }, 3000);
                    $("#cover").show();

                });
                $("#status").change(function(e) {
                    $("#cover").show();
                    e.preventDefault();
                    $('.btn-loadmore').remove();
                    var nik = $("#nik").val();
                    $("#nik").val(nik);
                    var inpstatus = $("#status").val();
                    if (inpstatus == ('Semua')) {
                        get_data(nik);
                    } else {
                        get_status(nik, inpstatus);
                    }
                    // AmagiLoader.show();
                    // setTimeout(() => {
                    //     AmagiLoader.hide();
                    // }, 3000);

                });


            });

            $('#close_salah').click(function() {
                $('#modal_salah').modal('hide');
            });

            $('#close_kosong').click(function() {
                $('#modal_kosong').modal('hide');
            });



            // Function untuk filter TAHUN
            function get_tahun(id, tahun) {
                $("#cover").show();
                $('#show').empty();
                $('#tahuna').empty();
                $('#statusa').empty();
                $.ajax({
                    url: "{{ url('wp/jaki_homeretribusi/get-data-retribusi-filter-tahun') }}",
                    dataType: "json",
                    type: "POST",
                    data: {
                        nik: id,
                        tahun: tahun,
                        _token: "{{csrf_token()}}"
                    },


                    success: function(data) {
                        if ($.trim(data)) {
                            var status_p = [];
                            var tahun = [];
                            var tahun3 = '';
                            var tahun4 = [];
                            var tahun5 = [];
                            var status = [];
                            var html = '';
                            var i;


                            // for (i = 0; i < data.length; i++) {
                            //     html += '<button class="dropdown-item" type="button">' + '</button>'                
                            // }$(".loader").show();
                            $("#cover").hide();

                            var d = new Date()
                            for (i = 0; i < data.length; i++) {
                                var MySQLDate = data[i].TANGGAL_PENETAPAN
                                var get_tahun1 = MySQLDate.replace(/[-]/g, '/')
                                get_tahun1 = Date.parse(get_tahun1)
                                var tahun2 = new Date(get_tahun1)
                                var tahun3 = tahun2.getFullYear()
                                var jum_retri = (parseInt(data[i].JUMLAH_POKOK) -
                                    parseInt(data[i].PENGURANGAN_POKOK))
                                var jum_retri_format = (jum_retri).toFixed(1).replace(/\d(?=(\d{3})+\.)/g, '$&,')
                                if (data[i].SUB_NAMA_REKENING == null) {
                                    data[i].SUB_NAMA_REKENING = ('')
                                } else {
                                    data[i].SUB_NAMA_REKENING = data[i].SUB_NAMA_REKENING
                                }
                                No = i + 1;
                                html += '<div class="card" style="margin-top: 16px;"><div class="card-body checkout-form">';
                                html +=
                                    '<div class="col-md-12" style="border-bottom-style: solid; border-bottom-width: thin; border-color:#ABABAB;">';
                                html += '<div class="d-flex flex-row">';
                                html += '   <div class="col">';
                                html += '<span class=" mb-3" style="color:#ABABAB;"> No SKRD</span>';
                                html += '<p>' + data[i].NO_PENETAPAN + '</p>';
                                html += '  </div>';
                                html += '   <div class="col">';
                                html += '<span class=" mb-3" style="color:#ABABAB;">Status SKRD</span>';
                                html += '<p>' + data[i].STATUS + '</p></div>';
                                html += '  </div>';
                                html += '  </div>';
                                html += '<div class="d-flex flex-row">';
                                html += '   <div class="col">';
                                html +=
                                    '      <span class=" mb-4" style="color:#ABABAB;"> Nama Pungutan Retribusi </span>';
                                html += '      <p>' + data[i].NAMA_REKENING_POKOK + '(' + data[i].SUB_NAMA_REKENING +
                                    ')</p>';
                                html += '  </div>';
                                html += '  <div class="col">';
                                html += '    <span class=" mb-3" style="color:#ABABAB;">Nilai Retribusi</span>';
                                html += '    <p>Rp.' + jum_retri_format + '</p>';
                                html += ' </div>';
                                html += '</div>';
                                html += '<div class="d-flex flex-row">';
                                html += '<div class="col">';
                                html += '   <span class=" mb-3" style="color:#ABABAB;"> Tanggal Terbit</span>';
                                html += '  <p>' + data[i].TANGGAL_PENETAPAN + '</p>';
                                html += ' </div>';
                                html += '  <div class="col">';
                                html += '     <span class=" mb-3" style="color:#ABABAB;"> Tanggal Jatuh Tempo</span>';
                                html += '    <p>' + data[i].TANGGAL_JATUH_TEMPO + '</p>';
                                html += ' </div></div>';
                                // $nop = data[i].no_identitas
                                // $nik = data[i].no_identitas
                                html += '<div class="d-flex flex-row">';
                                html += ' <div class="col">';
                                html +=
                                    ' <button class="btn-blue mt-3 w-100" type="button" onclick="return cetakSKRD(' +
                                    data[i].NO_PENETAPAN + ',' + data[i].NO_IDENTITAS +
                                    ')"data-type="confirm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer" viewBox="0 0 16 16">'
                                html += '<path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>'
                                html += '<path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>'
                                html += '</svg> Cetak SKRD</button>';
                                html += ' </div>';
                                html += ' <div class="col">';
                                html +=
                                    ' <button class="btn-green mt-3 w-100" type="button" onclick="return cetakSSRD(' +
                                    data[i].NO_PENETAPAN + ',' + data[i].NO_IDENTITAS +
                                    ')"data-type="confirm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer" viewBox="0 0 16 16">'
                                html += '<path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>'
                                html += '<path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>'
                                html += '</svg> Cetak SSRD</button>';
                                html += ' </div>';
                                html += ' </div>';
                                html += ' </div>';
                                html += '</div></div>';
                            }
                            $('#tahuna').html(html);
                            $('#tahuna').btnLoadmore({
                                showItem: 3,
                                whenClickBtn: 3,
                                classBtn: 'btn-load mt-3 w-100',
                                textBtn: 'Muat lebih banyak',
                                delayToScroll: 1000

                            });


                        } else {
                            $("#cover").hide();
                            $("#modal_salah").modal("show");

                        }

                    }
                });

            }



            // Function untuk filter STATUS

            function get_status(id, status) {
                $("#cover").show();
                $('#show').empty();
                $('#tahuna').empty();
                $('#statusa').empty();
                $.ajax({
                    url: "{{ url('wp/jaki_homeretribusi/get-data-retribusi-filter-status') }}",
                    dataType: "json",
                    type: "POST",
                    data: {
                        nik: id,
                        status: status,
                        _token: "{{csrf_token()}}"
                    },


                    success: function(data) {
                        if ($.trim(data)) {
                            var status_p = [];
                            var tahun = [];
                            var tahun3 = '';
                            var tahun4 = [];
                            var tahun5 = [];
                            var status = [];
                            var html = '';
                            var i;
                            $("#cover").hide();

                            // for (i = 0; i < data.length; i++) {
                            //     html += '<button class="dropdown-item" type="button">' + '</button>'                
                            // }

                            var d = new Date()
                            for (i = 0; i < data.length; i++) {
                                var MySQLDate = data[i].TANGGAL_PENETAPAN
                                var get_tahun1 = MySQLDate.replace(/[-]/g, '/')
                                get_tahun1 = Date.parse(get_tahun1)
                                var tahun2 = new Date(get_tahun1)
                                var tahun3 = tahun2.getFullYear()
                                var jum_retri = (parseInt(data[i].JUMLAH_POKOK) -
                                    parseInt(data[i].PENGURANGAN_POKOK))
                                var jum_retri_format = (jum_retri).toFixed(1).replace(/\d(?=(\d{3})+\.)/g, '$&,')
                                if (data[i].SUB_NAMA_REKENING == null) {
                                    data[i].SUB_NAMA_REKENING = ('')
                                } else {
                                    data[i].SUB_NAMA_REKENING = data[i].SUB_NAMA_REKENING
                                }
                                No = i + 1;
                                html += '<div class="card" style="margin-top: 16px;"><div class="card-body checkout-form">';
                                html +=
                                    '<div class="col-md-12" style="border-bottom-style: solid; border-bottom-width: thin; border-color:#ABABAB;">';
                                html += '<div class="d-flex flex-row">';
                                html += '   <div class="col">';
                                html += '<span class=" mb-3" style="color:#ABABAB;"> No SKRD</span>';
                                html += '<p>' + data[i].NO_PENETAPAN + '</p>';
                                html += '  </div>';
                                html += '   <div class="col">';
                                html += '<span class=" mb-3" style="color:#ABABAB;">Status SKRD</span>';
                                html += '<p>' + data[i].STATUS + '</p></div>';
                                html += '  </div>';
                                html += '  </div>';
                                html += '<div class="d-flex flex-row">';
                                html += '   <div class="col">';
                                html +=
                                    '      <span class=" mb-4" style="color:#ABABAB;"> Nama Pungutan Retribusi </span>';
                                html += '      <p>' + data[i].NAMA_REKENING_POKOK + '(' + data[i].SUB_NAMA_REKENING +
                                    ')</p>';
                                html += '  </div>';
                                html += '  <div class="col">';
                                html += '    <span class=" mb-3" style="color:#ABABAB;">Nilai Retribusi</span>';
                                html += '    <p>Rp.' + jum_retri_format + '</p>';
                                html += ' </div>';
                                html += '</div>';
                                html += '<div class="d-flex flex-row">';
                                html += '<div class="col">';
                                html += '   <span class=" mb-3" style="color:#ABABAB;"> Tanggal Terbit</span>';
                                html += '  <p>' + data[i].TANGGAL_PENETAPAN + '</p>';
                                html += ' </div>';
                                html += '  <div class="col">';
                                html += '     <span class=" mb-3" style="color:#ABABAB;"> Tanggal Jatuh Tempo</span>';
                                html += '    <p>' + data[i].TANGGAL_JATUH_TEMPO + '</p>';
                                html += ' </div></div>';
                                // $nop = data[i].no_identitas
                                // $nik = data[i].no_identitas
                                html += '<div class="d-flex flex-row">';
                                html += ' <div class="col">';
                                html +=
                                    ' <button class="btn-blue mt-3 w-100" type="button" onclick="return cetakSKRD(' +
                                    data[i].NO_PENETAPAN + ',' + data[i].NO_IDENTITAS +
                                    ')"data-type="confirm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer" viewBox="0 0 16 16">'
                                html += '<path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>'
                                html += '<path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>'
                                html += '</svg> Cetak SKRD</button>';
                                html += ' </div>';
                                html += ' <div class="col">';
                                html +=
                                    ' <button class="btn-green mt-3 w-100" type="button" onclick="return cetakSSRD(' +
                                    data[i].NO_PENETAPAN + ',' + data[i].NO_IDENTITAS +
                                    ')"data-type="confirm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer" viewBox="0 0 16 16">'
                                html += '<path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>'
                                html += '<path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>'
                                html += '</svg> Cetak SSRD</button>';
                                html += ' </div>';
                                html += ' </div>';
                                html += ' </div>';
                                html += '</div></div>';
                            }

                            $('#statusa').html(html);
                            $('#statusa').btnLoadmore({
                                showItem: 3,
                                whenClickBtn: 3,
                                classBtn: 'btn-load mt-3 w-100',
                                textBtn: 'Muat lebih banyak',
                                delayToScroll: 1000

                            });


                        } else {
                            $("#cover").hide();
                            $("#modal_salah").modal("show");

                        }

                    }
                });

            }
            // Function untuk cari
            function get_data(id) {
                $("#cover").show();
                $('#show').empty();
                $('#tahuna').empty();
                $('#statusa').empty();

                $.ajax({
                    url: "{{ url('wp/jaki_homeretribusi/get-data-retribusi') }}",
                    dataType: "json",
                    type: "POST",
                    data: {
                        nik: id,
                        _token: "{{csrf_token()}}"
                    },


                    success: function(data) {
                        if ($.trim(data)) {
                            var status_p = [];
                            var tahun = [];
                            var tahun3 = '';
                            var tahun4 = [];
                            var tahun5 = [];
                            var status = [];
                            var html = '';
                            var i;


                            // for (i = 0; i < data.length; i++) {
                            //     html += '<button class="dropdown-item" type="button">' + '</button>'                
                            // }
                            $("#cover").hide();

                            var d = new Date()
                            for (i = 0; i < data.length; i++) {
                                var MySQLDate = data[i].TANGGAL_PENETAPAN
                                var get_tahun1 = MySQLDate.replace(/[-]/g, '/')
                                get_tahun1 = Date.parse(get_tahun1)
                                var tahun2 = new Date(get_tahun1)
                                var tahun3 = tahun2.getFullYear()
                                var jum_retri = (parseInt(data[i].JUMLAH_POKOK) -
                                    parseInt(data[i].PENGURANGAN_POKOK))
                                var jum_retri_format = (jum_retri).toFixed(1).replace(/\d(?=(\d{3})+\.)/g, '$&,')
                                if (data[i].SUB_NAMA_REKENING == null) {
                                    data[i].SUB_NAMA_REKENING = ('')
                                } else {
                                    data[i].SUB_NAMA_REKENING = data[i].SUB_NAMA_REKENING
                                }
                                No = i + 1;
                                html += '<div class="card" style="margin-top: 16px;"><div class="card-body checkout-form">';
                                html +=
                                    '<div class="col-md-12" style="border-bottom-style: solid; border-bottom-width: thin; border-color:#ABABAB;">';
                                html += '<div class="d-flex flex-row">';
                                html += '   <div class="col">';
                                html += '<span class=" mb-3" style="color:#ABABAB;"> No SKRD</span>';
                                html += '<p>' + data[i].NO_PENETAPAN + '</p>';
                                html += '  </div>';
                                html += '   <div class="col">';
                                html += '<span class=" mb-3" style="color:#ABABAB;">Status SKRD</span>';
                                html += '<p>' + data[i].STATUS + '</p></div>';
                                html += '  </div>';
                                html += '  </div>';
                                html += '<div class="d-flex flex-row">';
                                html += '   <div class="col">';
                                html +=
                                    '      <span class=" mb-4" style="color:#ABABAB;"> Nama Pungutan Retribusi </span>';
                                html += '      <p>' + data[i].NAMA_REKENING_POKOK + '(' + data[i].SUB_NAMA_REKENING +
                                    ')</p>';
                                html += '  </div>';
                                html += '  <div class="col">';
                                html += '    <span class=" mb-3" style="color:#ABABAB;">Nilai Retribusi</span>';
                                html += '    <p>Rp.' + jum_retri_format + '</p>';
                                html += ' </div>';
                                html += '</div>';
                                html += '<div class="d-flex flex-row">';
                                html += '<div class="col">';
                                html += '   <span class=" mb-3" style="color:#ABABAB;"> Tanggal Terbit</span>';
                                html += '  <p>' + data[i].TANGGAL_PENETAPAN + '</p>';
                                html += ' </div>';
                                html += '  <div class="col">';
                                html += '     <span class=" mb-3" style="color:#ABABAB;"> Tanggal Jatuh Tempo</span>';
                                html += '    <p>' + data[i].TANGGAL_JATUH_TEMPO + '</p>';
                                html += ' </div>';
                                html += '</div>';
                                // $nop = data[i].no_identitas
                                // $nik = data[i].no_identitas
                                html += '<div class="d-flex flex-row">';
                                html += ' <div class="col">';
                                html +=
                                    ' <button class="btn-blue mt-3 w-100" type="button" onclick="return cetakSKRD(' +
                                    data[i].NO_PENETAPAN + ',' + data[i].NO_IDENTITAS +
                                    ')"data-type="confirm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer" viewBox="0 0 16 16">'
                                html += '<path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>'
                                html += '<path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>'
                                html += '</svg>Cetak SKRD</button>';
                                html += ' </div>';
                                html += ' <div class="col">';
                                html +=
                                    ' <button class="btn-green mt-3 w-100" type="button" onclick="return cetakSSRD(' +
                                    data[i].NO_PENETAPAN + ',' + data[i].NO_IDENTITAS +
                                    ')"data-type="confirm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer" viewBox="0 0 16 16">'
                                html += '<path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>'
                                html += '<path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>'
                                html += '</svg> Cetak SSRD</button>';
                                html += ' </div>';
                                html += ' </div>';
                                html += ' </div>';
                                html += '</div></div>';
                                status.push(data[i].STATUS)
                                tahun4.push(tahun3)
                            }
                            tahun5 = getUnique(tahun4);
                            tahun = '<option value="Semua">Semua Tahun...</option>';
                            for (i = 0; i < tahun5.length; i++) {
                                tahun += '<option value="' + tahun5[i] + '">' + tahun5[i] + '</option>';
                            }
                            status1 = getUnique(status);
                            status_p = '<option value="Semua">Semua Status...</option>';
                            for (i = 0; i < status1.length; i++) {
                                status_p += '<option value="' + status1[i] + '">' + status1[i] + '</option>';
                            }
                            $('#show').html(html);
                            $('#tahun').html(tahun);
                            $('#status').html(status_p);
                            $('#show').btnLoadmore({
                                showItem: 3,
                                whenClickBtn: 3,
                                classBtn: 'btn-load mt-3 w-100',
                                textBtn: 'Muat lebih banyak',
                                delayToScroll: 1000

                            });


                        } else {
                            $("#cover").hide();
                            $("#modal_salah").modal("show");

                        }

                    }
                });
            }

            function storeLogSearch(id) {
                $("#cover").show();
                $.ajax({
                        url: '{{url("wp/jaki_homeretribusi/search-log")}}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            nik: id
                        },
                        dataType: 'json',
                    })
                    .done(function(data) {

                    })
                    .fail(function(data) {

                    });
                // AmagiLoader.show();
                // setTimeout(() => {
                //     AmagiLoader.hide();
                // }, 3000);
                $("#cover").hide();

            }

            function storeLogCetakSKRD(id, nik) {
                $("#cover").show();
                $.ajax({
                        url: '{{url("wp/jaki_homeretribusi/cetak-skrd-log")}}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            nop: id,
                            nik: nik
                        },
                        dataType: 'json',
                    })
                    .done(function(data) {

                    })
                    .fail(function(data) {

                    });
                // AmagiLoader.show();
                // setTimeout(() => {
                //     AmagiLoader.hide();
                // }, 3000);
                // $("#cover").hide();
            }


            function storeLogCetakSSRD(id, nik) {
                $("#cover").show();
                $.ajax({
                        url: '{{url("wp/jaki_homeretribusi/cetak-ssrd-log")}}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            nop: id,
                            nik: nik
                        },
                        dataType: 'json',
                    })
                    .done(function(data) {

                    })
                    .fail(function(data) {

                    });
                // AmagiLoader.show();
                // setTimeout(() => {
                //     AmagiLoader.hide();
                // }, 3000);
                // $("#cover").hide();
            }

            function cetakSKRD(id, nik) {
                $("#cover").show();
                storeLogCetakSKRD(id, nik);
                $.ajax({
                    url: "{{url('wp/jaki_homeretribusi/cetak-skrd')}}",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id
                    },
                    dataType: 'json',
                    success: function(data) {
                        $("#cover").hide();

                        if (data.error == true) {
                            $("#modal_tidakditemukan").modal("show");
                        } else {
                            var url = '{{url("wp/jaki_homeretribusi/get-skrd")}}' + "/" + id;
                            // window.open(url);
                            var link = document.createElement('a');
                            link.href = url;
                            link.download = 'file.pdf';
                            link.dispatchEvent(new MouseEvent('click'));

                        }

                    }


                });
                // AmagiLoader.show();
                // setTimeout(() => {
                //     AmagiLoader.hide();
                // }, 3000);
                // $("#cover").hide();



            }



            function cetakSSRD(id, nik) {
                $("#cover").show();
                //id = '2220000911'; //untuk testing curl body json_encode true/false
                storeLogCetakSSRD(id, nik);
                $.ajax({
                    url: "{{url('wp/jaki_homeretribusi/cetak-ssrd')}}",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,

                    },
                    dataType: 'json',
                    success: function(data) {
                        $("#cover").hide();
                        if (data.error == true) {
                            $("#modal_tidakditemukan").modal("show");
                        } else {
                            var url = '{{url("wp/jaki_homeretribusi/get-ssrd")}}' + "/" + id;
                            // window.open(url);
                            // window.location.href = '{{url("wp/retribusi/get-skrd")}}' + "/" + id, '_blank';
                            var link = document.createElement('a');
                            link.href = url;
                            link.download = 'file.pdf';
                            link.dispatchEvent(new MouseEvent('click'));
                        }

                    }

                });
                // AmagiLoader.show();
                // setTimeout(() => {
                //     AmagiLoader.hide();
                // }, 3000);


            }
        </script>

</body>

</html>