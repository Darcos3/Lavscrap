<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electroventas | Login</title>
    <link href="{{ asset('inspinia/css/bootstrap.min.css') }}" rel="stylesheet">
    {{-- <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" rel="stylesheet"> --}}
    <link href="{{ asset('inspinia/css/animate.css') }}" rel="stylesheet">
    <link href="{{ asset('inspinia/css/styles.css') }}" rel="stylesheet">
    <style>
        .logo { width: 220px; height: auto; margin-left: auto !important; margin-right: auto !important; margin-top: 20px;  }
        .login, .login:hover, .login.active { background-color: #EB4D00; margin-top: 8px; cursor: pointer; width: 100% !important; border-radius: 6px; padding: 14px; margin-right: auto !important; margin-left: auto !important; }
        .login:hover { opacity: 0.8; }
        .form-group { margin-top: 4px; }
        input { padding:14px !important; border-radius: 6px; }
    </style>
</head>

<body class="gray-bg text-center">

    <div class="middle-box loginscreen animated fadeInDown">
        @yield('content')
        <p class="m-t"> <strong>Electroventas</strong><br> www.altosentido.net &copy; 2025</p>
    </div>

    <!-- Mainly scripts -->
    <script src="{{ asset('inspinia/js/jquery-3.1.1.min.js') }}"></script>
    <script src="{{ asset('inspinia/js/bootstrap.min.js') }}"></script>

</body>

</html>