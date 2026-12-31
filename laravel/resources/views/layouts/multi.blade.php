<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Bapenda | @yield('title')</title>
    <!-- core CSS -->

    @include('common.style')

    <link rel="shortcut icon" href="{{asset('images/icon.png')}}">
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="{{asset('template/multi')}}/images/ico/apple-touch-icon-144-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="{{asset('template/multi')}}/images/ico/apple-touch-icon-114-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="{{asset('template/multi')}}/images/ico/apple-touch-icon-72-precomposed.png">
    <link rel="apple-touch-icon-precomposed" href="{{asset('template/multi')}}/images/ico/apple-touch-icon-57-precomposed.png">
    @stack('style')
</head>
<!--/head-->

<body id="home" class="homepage">
    @yield('content')

    <script src="{{asset('template/adminbsb')}}/plugins/jquery/jquery.min.js"></script>
    <script src="{{asset('template/multi')}}/js/bootstrap.min.js" defer></script>
    <script src="{{asset('template/multi')}}/js/owl.carousel.min.js" defer></script>
    <script src="{{asset('template/multi')}}/js/mousescroll.js" defer></script>
    <script src="{{asset('template/multi')}}/js/smoothscroll.js" defer></script>
    <script src="{{asset('template/multi')}}/js/jquery.prettyPhoto.js" defer></script>
    <script src="{{asset('template/multi')}}/js/jquery.isotope.min.js" defer></script>
    <script src="{{asset('template/multi')}}/js/jquery.inview.min.js" defer></script>
    <script src="{{asset('template/multi')}}/js/wow.min.js" defer></script>
    <script src="{{asset('template/multi')}}/js/main.js" defer></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-B822W74BL8');
      </script>
    @stack('script')
</body>

</html>
