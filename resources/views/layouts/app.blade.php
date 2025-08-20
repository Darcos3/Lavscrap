<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electroventas | Login</title>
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
        .txt, a, a:hover { color: #EB4D0F; cursor:pointer; font-size: 15px; font-weight: 100 !important; }
        .overlay { position: absolute; background-color: rgba(0,0,0,0.5); width: 100%; height: 100vh; }
    </style>
    @yield('styles')
</head>

<body class="gray-bg">
    <div class="overlay">
        @yield('content')
    </div>

    <!-- Mainly scripts -->
    <script src="{{ asset('inspinia/js/jquery-3.1.1.min.js') }}"></script>
    <script src="{{ asset('inspinia/js/bootstrap.min.js') }}"></script>

</body>

</html>