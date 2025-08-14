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
    .salir { border: none !important; margin-top: 15px; font-weight: bolder;  }
    .icon { width: 40px; height: 40px; margin-left: auto; margin-right: auto; }
  </style>
  @yield('styles')
<body>
  <div id="wrapper">
    <nav class="navbar-default navbar-static-side" role="navigation">
        <div class="sidebar-collapse">
            <ul class="nav metismenu" id="side-menu">
                <li class="nav-header">
                    <div class="dropdown profile-element text-center"> 
                      <span>
                        <img alt="logo" class="img-responsive img-rounded" src="{{ asset('img/logo.webp') }}" />
                      </span>
                      <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <span class="clear"> 
                          <span class="block m-t-xs"> <strong class="font-bold">User</strong>
                        </span> 
                        <span class="text-muted text-xs block">Email </span> 
                      </a>
                    </div>
                    <div class="logo-element">
                        <img src='{{ asset('img/icon2.png') }}' class='img-responsive img-rounded icon'>
                    </div>
                </li>
                <li @if( Route::is('configuracion.index') ) class='active' @endif>
                    <a href="{{ route('configuracion.index') }}"><i class="fa fa-th"></i> <span class="nav-label">Configuración</span> </a>
                </li>
                <li @if( Route::is('productos.index') ) class='active' @endif>
                  <a href="{{ route('productos.index') }}"><i class="fa fa-cubes"></i> <span class="nav-label">Productos</span></a>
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
                    <h2>@yield('title')</h2>
                    {{-- <ol class="breadcrumb">
                        <li>
                            <a href="index.html">This is</a>
                        </li>
                        <li class="active">
                            <strong>Breadcrumb</strong>
                        </li>
                    </ol> --}}
                </div>
                <div class="col-sm-4 text-right">
                    {{-- <div class="title-action">
                        <a href="" class="btn btn-primary">This is action area</a>
                    </div> --}}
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
                    <strong>Sumy - Electroventas</strong> www.altosentido.net &copy; 2025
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