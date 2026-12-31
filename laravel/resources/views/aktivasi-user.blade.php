<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>Pajak Online | Badan Pendapatan Daerah - DKI Jakarta</title>

  <!-- Bootstrap core CSS -->
  <link href="{{asset('template/aktivasi')}}/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom fonts for this template -->
  <link href="{{asset('template/aktivasi')}}/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="{{asset('template/aktivasi')}}/vendor/simple-line-icons/css/simple-line-icons.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,300italic,400italic,700italic" rel="stylesheet" type="text/css">

  <!-- Custom styles for this template -->
  <link href="{{asset('template/aktivasi')}}/css/landing-page.min.css" rel="stylesheet">

</head>

<body>

  <!-- Navigation -->
  <nav class="navbar navbar-light bg-light static-top">
    <div class="container">
      <img src="{{asset('images/logo.png')}}" height="40">
      <a class="navbar-brand" href="{{ url('/login') }}">Pajak Online | Badan Pendapatan Daerah - DKI Jakarta</a>
      @if($info['status'] == 'success')
      <a class="btn btn-primary" href="{{ url('/login') }}">Login</a>
      @else 
      <a class="btn btn-primary" href="{{ url('/register') }}">Registrasi</a>
      @endif
    </div>
  </nav>

  <!-- Masthead -->
  <header class="masthead text-white text-center">
    <div class="overlay"></div>
    <div class="container">
      <div class="row">
        <div class="col-xl-9 mx-auto">
          <h1 class="mb-5">{{$info['title']}}!</h1>
          <p>{{$info['message']}}</p>
        </div>
        <div class="col-md-10 col-lg-8 col-xl-7 mx-auto">
          <form>
            <div class="form-row">
              <div class="col-12 col-md-3 mx-auto">
                @if($info['status'] == 'success')
                <button type="submit" formaction="{{ url('/login') }}" class="btn btn-block btn-lg btn-primary">Login</button>
                @else
                <button type="submit" formaction="{{ url('/register') }}" class="btn btn-block btn-lg btn-primary">Register</button>
                @endif
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </header>

  <!-- Footer -->
  <footer class="footer bg-light">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 h-100 text-center text-lg-left my-auto">
          <p class="text-muted small mb-4 mb-lg-0">&copy; Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.</p>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap core JavaScript -->
  <script src="{{asset('template/aktivasi')}}/vendor/jquery/jquery.min.js"></script>
  <script src="{{asset('template/aktivasi')}}/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>
