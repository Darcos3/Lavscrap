<!doctype html>
<html lang="en" data-bs-theme="auto">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="Alto Sentido | Electroventas">
  <title>Electroventas | @yield('title')</title>

  <link href="{{ asset('inspinia/css/bootstrap.css') }}" rel="stylesheet">
  <link href="{{ asset('inspinia/css/animate.css') }}" rel="stylesheet">
  <link href="{{ asset('inspinia/css/styles.css') }}" rel="stylesheet">
  <link href="{{ asset('inspinia/css/datatables.css') }}" rel="stylesheet">
  <link href="{{ asset('inspinia/css/fontawesome.css') }}" rel="stylesheet">
  <style>
    body { background-image: url(img/bg.jpg); background-size: cover; overflow: hidden; }
    .logo { margin: 0 auto; width: 250px; height: auto; }
    .loginscreen { border: 1px solid #999; border-radius: 8px; background-color: #eee; 
        padding: 25px; margin-top: 55px; box-shadow: inset 0px 0px 4px 0px #333; }
    .form-group > input, .btn { border-radius: 10px; }
    .btnlogin { background-color: #EB4D0F !important; border-color: #EB4D0F;}
    .txt, a, a:hover { color: #EB4D0F; cursor:pointer }
  </style>
  @yield('styles')
</head>

<body class="gray-bg">

    <div class="middle-box text-center loginscreen  animated fadeInDown">
        <div>
            <img src="{{ asset('img/logo.png') }}" class="img img-fluid logo"><br>
            <p class="text-uppercase txt">inicio de sesion</p>
            <p>Completa los datos de acceso</p>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <input type="email" class="form-control" placeholder="Correo electrónico" required>
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" placeholder="Password" required>
                </div>
                <button type="submit" class="btn btn-primary block full-width m-b text-uppercase btnlogin">Iniciar</button>

                <a href="#"><small>¿Olvidaste tu contraseña?</small></a>
            </form>
            <p class="m-t"> <strong>Electroventas</strong><br>www.altosentido.net &copy; 2025 </p>
        </div>
    </div>
</body>

</html>