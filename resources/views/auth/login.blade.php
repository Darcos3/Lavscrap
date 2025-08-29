@extends('layouts.app')

@section('content')
    <div class="middle-box text-center loginscreen  animated fadeInDown">
        <div class="row">
            <div class="col-md-6 left">
                <img src="{{ asset('img/logo.png') }}" class="img img-fluid logo"><br>
                <p class="text-uppercase txt0">ferretería electroventas</p>
                <p>Importe productos desde plataformas como Alegra & exporte a otras plataformas fácilmente con unos cuantos clicks,  como:
                    <ul class="nav nav-left">
                        <li>- Exito</li>
                        <li>- Falabella</li>
                        <li>- Mercado Libre | <em class="label label-danger">Próximamente</em></li>
                        <li>- Rappi | <em class="label label-danger">Próximamente</em></li>
                    </ul>
                </p>
                
            </div>

            <div class="col-md-6 right">
                {{-- <img src="{{ asset('img/icon.png') }}" class="img img-fluid icon2"><br> --}}
                <i class="fa fa-sign-in fa-5x text-warning icon2"></i><br>
                <p class="text-uppercase txt">inicio de sesion</p>
                <p>Completa los datos de acceso</p>
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="row mb-3">
                        <div class="form-group">
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ 'admin@test.com', old('email') }}" placeholder="Correo electrónico *" required autocomplete="email" autofocus>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="form-group">
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Contraseña *" required autocomplete="current-password" value="12345678">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-0">
                        <button type="submit" class="btn dim btn-primary block full-width m-b text-uppercase btnlogin">
                            {{ __('Login') }}
                        </button>
                        <a class="form-check-label" for="remember" href="{{ route('password.request') }}">
                            {{ __('¿Olvidaste tu contraseña?') }}
                        </a><br><br>
                        www.altosentido.net &copy; 2025
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
