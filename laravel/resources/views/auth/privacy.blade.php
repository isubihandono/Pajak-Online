@extends('layouts.loginbsb2')
@section('title', 'LOGIN')
@section('content')
<div class="body">
    <div class="logo text-center p-t-35 p-b-30">
        <img src="{{asset('images/bprd_logo_white.png')}}" height="100">
    </div>
    <div class="col-lg-offset-1 col-md-offset-1 col-lg-10 col-md-8 col-sm-10 col-xs-12">
        <div>
            @include('common.status')
            <div class="card m-b-15" style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 10px;">
                <div class="body p-t-0 p-b-0 p-l-0 p-r-0 m-b-50">
                    <ul class="nav nav-tabs tab-col-none text-center" role="tablist">
                        <li role="presentation" class="active" style="width: 100%;">
                            <a href="#home_with_icon_title" data-toggle="tab" style="border-radius: 10px 10px 0 0">
                                Privacy & Policy
                            </a>
                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content p-b-0 p-t-15 p-l-15 p-r-15">
                        <div role="tabpanel" class="tab-pane animated fadeIn active" id="home_with_icon_title">
                            <div class="row">
                                <div class="body">
                                <h3>Selamat Datang di Petugas Pajak Online Petugas</h3><br><br>

<h4>Syarat dan Ketentuan</h4>
<p>Syarat & ketentuan yang ditetapkan di bawah ini mengatur Pengguna layanan yang yang disediakan oleh Pajak Online Petugas, baik berupa informasi, 
teks, grafik, atau data lain, unduhan, unggahan, atau menggunakan layanan (secara garis besar disebut sebagai data atau konten). 
Pengguna disarankan membaca dengan seksama karena dapat berdampak kepada hak dan kewajiban Pengguna di bawah hukum.
<br><br>
Aplikasi Pajak Online Petugas hanya bisa digunakan oleh Pegawai Badan Pendapatan Daerah
<br><br>
Badan Pendapatan Daerah DKI Jakarta juga menyediakan Pajak Online Petugas dalam bentuk Aplikasi Mobile secara Web View<br />
Applikasi bisa<a href="">link</a> 
<br><br>
Kami berhak untuk mengubah Syarat & Ketentuan ini dari waktu ke waktu tanpa pemberitahuan. Pengguna mengakui dan menyetujui bahwa merupakan tanggung jawab Pengguna untuk meninjau Syarat & Ketentuan ini secara berkala untuk mengetahui perubahan apa pun. Dengan tetap mengakses dan menggunakan layanan Bapenda Mobile, maka Pengguna dianggap menyetujui perubahan-perubahan dalam Syarat & Ketentuan.
</p>

<br>

<h4>Privasi</h4>
Privasi Pengguna adalah hal yang sangat penting bagi kami. Pengguna layanan tunduk pada kebijakan privasi Pajak Online Petugas, 
yang menjelaskan bagaimana Pajak Online Petugas mengumpulkan dan menggunakan informasi pribadi Pengguna.

<br><br><br><br>
<h4>Term & Condition</h4>
<p>Our Term and Condition Below are listed for Pajak Online Petugas user, including information, text, graph, and other contain.
<br>This condition used for all User and enforce.

<br><br>
This Application eligible for Badan Pendapatan Daerah Employee only.
<br><br>
Badan Pendapatan Daerah DKI Jakarta also provide Pajak Online Petugas in mobile application using web view method.<br />
you can Download our Mobile Application in Playtore using this <a href="">link</a>
<br><br>
We reserve the right to change these Terms & Conditions from time to time without notice. The User acknowledges and agrees that it is the User's responsibility to review these Terms & Conditions periodically to be aware of any changes. By continuing to access and use Bapenda Mobile services, the User is deemed to have agreed to the changes in the Terms & Conditions.
</p>

<br><br>

<h4>Privacy</h4>
User privacy is very important to us. Service users are subject to the Online Tax Officer privacy policy,
which explains how the Online Tax Officer collects and uses User's personal information.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="clearfix"></div>
<div class="col-xs-12 p-t-20" id="footer-login">
    <div class="container text-center">
        <div class="col-md-3 p-t-15 font-28 hidden-sm hidden-xs">
            <i class="fas fa-phone col-green"></i> 1500-177
        </div>
        <div class="col-md-6 p-t-15 font-14">
                <p class="text-muted small mb-4 mb-lg-0 col-black">
                    &copy; Badan Pendapatan Daerah<br>
                    Gedung Dinas Teknis Jl. Abdul Muis No.66<br>
                    Jakarta Pusat - Daerah Khusus Ibukota Jakarta 10110
                </p>
                <p class="text-muted small mb-4 mb-lg-0 col-black"> Sertifikat elektronik dijamin oleh<br>
                    <img src="{{asset('images/logo_bsre.png')}}" height="50">
                </p>
        </div>
        <div class="col-md-3 p-t-15 font-28 hidden-sm hidden-xs">
            <a href="https://www.facebook.com/Humaspajakjakarta" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fa fa-facebook-square"></i></a>
            <a href="https://www.instagram.com/humaspajakjakarta" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fa fa-instagram"></i></a>
            <a href="https://twitter.com/humaspajakjkt" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fa fa-twitter-square"></i></a>
        </div>
    </div>
</div>
@endsection
@push('style')
<style type="text/css">
    body {
        position: relative;
        margin: 0;
        padding-bottom: 165px;
        min-height: 100vh;
    }
    #box-login {
        max-width: 400px;
        margin: 0 auto;
    }
    #footer-login {
        background: white;
        padding: 15px;
        font-size: 18px;
        line-height: 1;
        position: absolute;
        bottom: 0;
    }
</style>
@endpush
