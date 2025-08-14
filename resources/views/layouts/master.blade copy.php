<!doctype html>
<html lang="en" data-bs-theme="auto">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
  <meta name="generator" content="Hugo 0.145.0">
  <title>Electroventas | @yield('title')</title>
  <link rel='stylesheet' href="{{ asset('css/bootstrap.min.css') }}">
  <link rel='stylesheet' href="{{ asset('css/dashboard.css') }}">
  <link href="{{ asset('css/datatables.css') }}" rel="stylesheet">
  <style>
    /* body, .sidebar {
      height: 100vh;
    } 
    .footer {
      color: #333;
      text-align: center;
    }
    .footer a {
      text-decoration: none;
      color: #333;
    }
    main {
      padding-top: 20px !important;
    }
    .nav li.active {
      background-color: #fff;
      padding-top: 10px;
      padding-bottom: 10px;
    }
    .nav li a {
      color: #fff !important;
      font-weight: 100 !important;
    }
    .nav li a.active{
      font-weight: bolder !important;
      color: #333 !important;
    } */
  </style>
  @yield('styles')
</head>

<body>
  <nav class="navbar navbar-inverse navbar-fixed-top">
    <div class="container-fluid">
      <div class="navbar-header">
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
          <span class="sr-only">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
        <a class="navbar-brand" href="#">Electroventas - Sumy</a>
      </div>
      <div id="navbar" class="navbar-collapse collapse">
        <ul class="nav navbar-nav navbar-right">
          <li><a href="#">Salir</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-3 col-md-2 sidebar">
        <ul class="nav nav-sidebar">
          <li @if( Route::is('configuracion.index') ) class="active" @endif ><a href="{{ route('configuracion.index') }}">Configuración</a></li>
          <li @if( Route::is('productos.index') ) class="active" @endif ><a href="{{ route('productos.index') }}">Productos</a></li>
        </ul>
      </div>
      <div class="col-sm-9 col-sm-offset-3 col-md-10 col-md-offset-2 main">
        @yield('content')
      </div>
    </div>
  </div>

  <script src="{{ asset('js/jquery.min.js') }}"></script>  
  <script src="{{ asset('js/bootstrap.min.js') }}"></script>
  {{-- <script src="{{ asset('js/dataTables.bootstrap.js') }}"></script> --}}
  <script src="{{ asset('js/dataTables.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
  @yield('scripts')
</body>

</html>