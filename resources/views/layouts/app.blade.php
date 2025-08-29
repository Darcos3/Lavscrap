<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Electroventas | Login</title>
    <link rel="shortcut icon" href="{{ asset('img/icon2.png') }}">
    <link href="{{ asset('inspinia/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('inspinia/css/animate.css') }}" rel="stylesheet">
    <link href="{{ asset('inspinia/css/styles.css') }}" rel="stylesheet">
    <link href="{{ asset('inspinia/css/datatables.css') }}" rel="stylesheet">
    <link href="{{ asset('inspinia/css/fontawesome.css') }}" rel="stylesheet">
    <style>
        body { background-image: url(../img/bg.jpg); background-size: cover; overflow: hidden; }

        .left { border-right: 2px dotted #EB4D0F }
        .right { padding-left: 50px; padding-right: 50px }
        .middle-box { max-width: 650px; z-index: 100; margin: 0 auto; padding-top: 40px;}
        .logo { margin: 0 auto; width: 250px; height: auto; box-shadow: inset 0 0 10px 0 #eee; margin-bottom: 20px; }
        .icon2 { margin: 0 auto;  color: #EB4D0F; text-shadow: inset 0px 0px 20px 0px #222; }
        .loginscreen { border: 1px solid #999; border-radius: 8px; background-color: #eee; 
            padding: 25px; margin-top: 15%; width: inherit !important; 
            box-shadow: inset 0px 0px 4px 0px #333; }
        .form-group > input, .btn { border-radius: 10px; }
        .btnlogin { background-color: #EB4D0F !important; border-color: #EB4D0F;}
        .txt, a, a:hover { color: #EB4D0F; cursor:pointer; font-size: 15px; font-weight: 100 !important; }
        .txt0 { color: #EB4D0F; cursor:pointer; font-size: 18px; font-weight: 500 !important; }
        .nav-left { text-align: left !important; padding-left: 20px; list-style:disc !important; }
        .nav-left li { margin-bottom: 10px; }
        .label { border-radius: 10px 0px 10px 0px; font-weight: 400 !important }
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