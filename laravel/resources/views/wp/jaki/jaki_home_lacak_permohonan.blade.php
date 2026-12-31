<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Lacak-permohonan">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="theme-color" content="#0134d4">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <!-- The above 4 meta tags must come first in the head; any other head content must come after these tags -->
    <!-- Title -->
    <title>Lacak Permohonan</title>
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
                        <h6 class="user-name mb-0">Lacak Permohonan</h6><span>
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
                        <h6 class="mb-3">Cek Nomor Pelayanan</h6>
                        <form>
                            <div class="form-group">
                                <input class="form-control mb-3" type="number" id="nopel" placeholder="Masukan Nomor Pelayanan" oninput="checkInputLength(this, 18)">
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
                        <!-- Ganti elemen select dengan tabel -->
                        <table class="table table-bordered" id="dataPJK-table">
                            <thead>
                                <tr>
                                    <!-- <th colspan="2">Info Permohonan</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <!-- <tr>
                                    <td>NOPD</td>
                                    <td id="nopd">-</td>
                                </tr>
                                <tr>
                                    <td>Nama Objek</td>
                                    <td id="nama_objek">-</td>
                                </tr>
                                <tr>
                                    <td>Alamat</td>
                                    <td id="alamat">-</td>
                                </tr>
                                <tr>
                                    <td>Status Pelayanan</td>
                                    <td id="status_pelayanan">-</td>
                                </tr>
                                <tr>
                                    <td>Keterangan</td>
                                    <td id="nm_pelayanan">-</td>
                                </tr> -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="container" style="margin-bottom:30px;">
            <div class="d-flex flex-row">
                <div class="modal" tabindex="-1" id="modal_kosong" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content animate-bottom">
                            <div class="modal-body">
                                <img src="{{asset('asset/template/mobile_fix/img/new-img/tidakditemukan.svg')}}" width="269" height="200" style="text-align:center" class="center">
                                <h5 class="text-secondary" style="text-align:center" style="margin-top: 24px">Nomor Pelayanan Tidak Boleh Kosong</h5>
                                <p class="text-secondary" style="text-align:center">Silahkan mengisi kembali Nomor Pelayanan</p>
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
                                <p class="text-secondary" style="text-align:center">Silahkan periksa kembali kesesuaian Nomor Pelayanan</p>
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
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>


        <script type="text/javascript">
            $("#cover").hide();
            let mybutton = document.getElementById("myBtn");
            // window.onscroll = function() {
            //     scrollFunction()
            // };

            // function scrollFunction() {
            //     if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
            //         mybutton.style.display = "block";
            //     } else {
            //         mybutton.style.display = "none";
            //     }
            // }

            function topFunction() {
                document.body.scrollTop = 0;
                document.documentElement.scrollTop = 0;
            }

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
                $("#cari").click(function(e) {
                    $("#cover").show();
                    e.preventDefault();
                    $('.btn-loadmore').remove();
                    var inpnopel = $("#nopel").val();
                    if (inpnopel.length == '') {
                        $("#modal_kosong").modal("show");
                        $("#cover").hide()

                    } else {
                        // storeLogSearch(inpnopel);
                        get_data(inpnopel);
                    }
                });
            });

            $('#close_salah').click(function() {
                $('#modal_salah').modal('hide');
            });

            $('#close_kosong').click(function() {
                $('#dataPJK-table tbody').empty();
                $('#modal_kosong').modal('hide');
            });

            // Function untuk cari
            function get_data(id) {
                $("#cover").show();

                $.ajax({
                    url: "{{ url('wp/jaki_home_lacak_permohonan/get-data-pajak') }}",
                    dataType: "json",
                    type: "POST",
                    data: {
                        nopel: id,
                        _token: "{{csrf_token()}}"
                    },
                    success: function(data) {
                        console.log(data);
                        // Kosongkan tabel
                        // $('#dataPJK-table tbody').empty();

                        // Cek apakah data tidak kosong
                        if (data) {
                            if(id.length >= 16) {
                                if (data && Object.keys(data).length > 0) {
                                    // Isi data ke dalam tabel
                                    var tgl_permohonan = moment(data.tgl_permohonan).format('DD/MM/YYYY');
                                    var html = '';
                                    html += '<table class="table table-bordered" id="dataPJK-table">';
                                    html += '<thead>';
                                    html += '<tr>';
                                    html += '<th colspan="2">Informasi Permohonan';
                                    html += '</tr>';
                                    html += '</thead>';
                                    html += '<tbody>';
                                    html += '<tr>';
                                    html += '<td width="30%">Tgl. Permohonan</td>';
                                    html += '<td width="70%" id="tgl_permohonan">' + tgl_permohonan + '</td>';
                                    html += '</tr>';
                                    html += '<tr>';
                                    html += '<td>No. Pelayanan</td>';
                                    html += '<td id="no_pelayanan">' + data.no_pelayanan + '</td>';
                                    html += '</tr>';
                                    html += '<tr>';
                                    html += '<tr>';
                                    html += '<td>NOPD</td>';
                                    html += '<td id="nopd">' + data.nopd + '</td>';
                                    html += '</tr>';
                                    html += '<tr>';
                                    html += '<td>Nama Objek</td>';
                                    html += '<td id="nama_objek">' + data.nm_op + '</td>';
                                    html += '</tr>';
                                    html += '<tr>';
                                    html += '<td>Alamat</td>';
                                    html += '<td id="alamat">' + data.alamat_op + '</td>';
                                    html += '</tr>';
                                    html += '<tr>';
                                    html += '<td>Jenis Pajak</td>';
                                    html += '<td id="nm_jns_pajak">' + data.nm_jns_pajak + '</td>';
                                    html += '</tr>';
                                    html += '<tr>';
                                    html += '<td>Jenis Pelayanan</td>';
                                    html += '<td id="nm_pelayanan">' + data.nm_pelayanan + '</td>';
                                    html += '</tr>';
                                    html += '<tr>';
                                    html += '<td>Status</td>';
                                    html += '<td id="status_pelayanan"><strong>' + data.ket_status + '</strong></td>';
                                    // html += '<td id="status_pelayanan"><div class="box-green text-right"><label class="form-label" style="font-size: 12px;">' + data.ket_status + '</label></div> </td>';
                                    html += '</tr>';
                                    html += '<tr>';
                                    html += '<td>Keterangan</td>';
                                    if (data.pesan_petugas) {
                                        html += '<td id="keterangan">' + data.pesan_petugas + '</td>';
                                    } else {
                                        html += '<td id="keterangan">-</td>';
                                    }
                                    html += '</tr>';
                                    // ... Tambahkan baris-baris tabel lainnya sesuai kebutuhan Anda
                                    html += '</tbody>';
                                    html += '</table>';

                                    // Masukkan HTML yang telah dibuat ke dalam elemen yang sesuai
                                    $('#dataPJK-table tbody').html(html);
                                } else {
                                    $('#dataPJK-table tbody').empty();
                                    $("#cover").hide();
                                    $("#modal_salah").modal("show");
                                }
                            } else {
                                $('#dataPJK-table tbody').empty();
                                $("#cover").hide();
                                $("#modal_salah").modal("show");
                            }
                        } else {
                            // Tampilkan pesan jika data kosong
                            $('#dataPJK-table tbody').append($('<tr>').append($('<td colspan="2" align="center">').text('Tidak ada data.')));
                            $('#dataPJK-table tbody').empty();
                        }
                        // Sembunyikan cover setelah menampilkan data
                        $("#cover").hide();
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

            function checkInputLength(input, maxLength) {
                if (input.value.length > maxLength) {
                    input.value = input.value.slice(0, maxLength); // Memotong nilai input jika lebih panjang dari maxLength
                }
            }
        </script>

</body>

</html>