<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Pajak Online Jakarta | Badan Pendapatan Daerah - DKI Jakarta</title>
    <!-- Favicon-->
    <link rel="icon" href="{{asset('images')}}/icon.png" type="image/x-icon">

    <!-- Google Fonts -->
    {{-- <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet" type="text/css"> --}}
    <link href="{{asset('ext')}}/font/roboto/roboto.css" rel="stylesheet">
    <!-- <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css"> -->
    <link href="{{asset('ext')}}/materialicon/material-icons.css" rel="stylesheet">

    <!-- Font Awesome  -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">

    <!-- Bootstrap Core Css -->
    <link href="{{asset('template/adminbsb')}}/plugins/bootstrap/css/bootstrap.css" rel="stylesheet">

    <!-- Waves Effect Css -->
    <link href="{{asset('template/adminbsb')}}/plugins/node-waves/waves.css" rel="stylesheet" />

    <!-- Animation Css -->
    <link href="{{asset('template/adminbsb')}}/plugins/animate-css/animate.css" rel="stylesheet" />

    <!-- Font Css -->
    <link href="{{asset('ext/font')}}/font.css" rel="stylesheet">

    <!-- Custom Css -->
    <link href="{{asset('template/adminbsb')}}/css/new_style.css" rel="stylesheet">

    <!-- Bootstrap Select Css -->
    <link href="{{asset('template/adminbsb')}}/plugins/bootstrap-select/css/bootstrap-select.css" rel="stylesheet" />
    @stack('style')
</head>

<body style="background-image: url({{asset('images/bg-po-new.jpg')}});
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed;">
    @yield('content')

    <!-- Jquery Core Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/jquery/jquery.min.js"></script>


    <!-- Bootstrap Core Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/bootstrap/js/bootstrap.js"></script>


    <!-- Waves Effect Plugin Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/node-waves/waves.js"></script>

    <!-- Validation Plugin Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
    <script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>

    <!-- Select Plugin Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/bootstrap-select/js/bootstrap-select.js"></script>


    <!-- Custom Js -->
    <script src="{{asset('template/adminbsb')}}/js/admin.js"></script>
    <script src="{{asset('template/adminbsb')}}/js/pages/examples/sign-up.js"></script>
    @stack('script')
</body>

</html>
