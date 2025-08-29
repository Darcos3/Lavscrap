<?php 
  $t = null;
  $count_f = Session::get('count_f');
  $count_e = Session::get('count_e');
?> 
<!doctype html>
<html lang="en" data-bs-theme="auto">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="Alto Sentido | Electroventas">
  <title>Electroventas | @yield('title')</title>
  
  <link rel="shortcut icon" href="{{ asset('img/icon2.png') }}">
  <link href="{{ asset('inspinia/css/bootstrap.css') }}" rel="stylesheet">
  <link href="{{ asset('inspinia/css/animate.css') }}" rel="stylesheet">
  <link href="{{ asset('inspinia/css/styles.css') }}" rel="stylesheet">
  <link href="{{ asset('inspinia/css/datatables.css') }}" rel="stylesheet">
  <link href="{{ asset('inspinia/css/fontawesome.css') }}" rel="stylesheet">
  <style>
    .salir { border: none !important; margin-top: 15px; font-weight: bolder;  }
    .icon { width: 40px; height: 40px; margin-left: auto; margin-right: auto; }
    .txt-r { margin-left: 20% !important }
    .falabella, .falabella:hover, .falabella.active { background-color: #AAD63E; color: #111 !important; text-shadow: 1px 2px 3px #333; }
    .exito, .exito:hover, .exito.active { background-color: #eaea0e; color: #333 !important;  font-weight: bolder; }
   
    .lbl-falabella { color: #AAD63E; text-shadow: 1px 2px 3px #333;  }
    .lbl-exito { color: #eaea0e; text-shadow: 1px 2px 3px #333;  }
  </style>
  @yield('styles')
</head>
<body>
  <div id="wrapper">
    <nav class="navbar-default navbar-static-side" role="navigation">
        <div class="sidebar-collapse">
            <ul class="nav metismenu" id="side-menu">
                <li class="nav-header">
                    <div class="dropdown profile-element text-center"> 
                      <span>
                        <img alt="logo" class="img-responsive img-rounded" src="{{ asset('img/logo.png') }}" />
                      </span>
                      <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <span class="clear"> 
                          <span class="block m-t-xs"> <strong class="font-bold">{{ Auth::user()->name  }}</strong>
                        </span> 
                        <span class="text-muted text-xs block">{{ Auth::user()->email }} </span> 
                      </a>
                    </div>
                    <div class="logo-element">
                        <img src='{{ asset('img/icon2.png') }}' class='img-responsive img-rounded icon'>
                    </div>
                </li>
                <li @if( Route::is('configuracion.index') ) class='active' @endif>
                    <a href="{{ route('configuracion.index') }}"><i class="fa fa-cogs fa-2x"></i> <span class="nav-label">Configuración</span> </a>
                </li>
                {{-- Usuarios --}}
                <li @if( Route::is('usuarios.index') || Route::is('usuario.ver') ) class='active' @endif>
                  <a href="{{ route('usuarios.index') }}"><i class="fa fa-users fa-2x"></i> <span class="nav-label">Usuarios</span></a>
                </li>
                {{-- Productos --}}
                <li @if( Route::is('productos.index' || 'productos.view') ) class='active' @endif>
                  <a href="{{ route('productos.index') }}"><i class="fa fa-cubes fa-2x"></i> <span class="nav-label">Productos</span></a>
                </li>
                {{-- Exportaciones --}}
                <li @if( Route::is('status.F') ) class='active' @endif>
                  <a href="{{ Route('status.F') }}">
                      <i class="fa fa-th lbl-falabella"></i> 
                      <span class="nav-label lbl-falabella">Falabella</span> 
                      <small @if($count_f > 0) class="txt-r label falabella" @else class="txt-r label" @endif">{{ $count_f }}</small>
                    </a>
                </li>
                <li @if( Route::is('status.E') ) class='active' @endif>
                  <a href="{{ Route('status.E') }}">
                    <i class="fa fa-exclamation lbl-exito"></i> 
                    <span class="nav-label lbl-exito">Exito</span> 
                    <small @if($count_e > 0) class="txt-r label exito" @else class="txt-r label" @endif">{{ $count_e }}</small></a>
                </li>
                {{-- Bitacora --}}
                <li @if( Route::is('bitacoras.index') || Route::is('bitacoras.ver') ) class='active' @endif>
                  <a href="{{ route('bitacoras.index') }}"><i class="fa fa-book fa-2x"></i> <span class="nav-label">Bitácoras</span></a>
                </li>
            </ul>
        </div>
    </nav>

    <div id="page-wrapper" class="gray-bg">
      <div class="row border-bottom">
        <nav class="navbar navbar-static-top  " role="navigation" style="margin-bottom: 0">
          <div class="navbar-header">
            <a class="navbar-minimalize minimalize-styl-2 btn btn-primary " href="#"><i class="fa fa-bars"></i> </a>
          </div>
          <ul class="nav navbar-top-links navbar-right">
              <li>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                  @csrf
                  <button class='text-danger text-uppercase salir' type='submit'> <i class="fa fa-power-off"></i> Cerrar Sesion</button>
                </form>
              </li>
          </ul>
        </nav>
        </div>
            <div class="row wrapper border-bottom white-bg page-heading">
                <div class="col-sm-8">
                    <h2>
                      <i class="@yield('icono')"></i> 
                      @yield('title')
                    </h2>
                </div>
                <div class="col-sm-4 text-right">
                    @yield('actions')
                </div>
            </div>

            <div class="wrapper wrapper-content">
                <div class="animated fadeInRightBig">
                    @yield('content')
                </div>
            </div>
            <div class="footer">
                <div>
                    <strong>Electroventas</strong> www.altosentido.net &copy; 2025
                </div>
            </div>

        </div>
      </div>

    <!-- Mainly scripts -->
    <script src="{{ asset('inspinia/js/jquery-3.1.1.min.js') }}"></script>
    <script src="{{ asset('inspinia/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('inspinia/js/metisMenu.js') }}"></script>
    <script src="{{ asset('inspinia/js/slimscroll.min.js') }}"></script>

    <!-- Custom and plugin javascript -->
    <script src="{{ asset('inspinia/js/inspinia.js') }}"></script>
    <script src="{{ asset('js/dataTables.js') }}"></script>
    
    @yield('scripts')
</body>

</html>