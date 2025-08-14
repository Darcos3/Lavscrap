@extends('layouts.app')


@section('content')
    <div class="middle-box text-center loginscreen  animated fadeInDown">
        <div>
            <img src="{{ asset('img/logo.png') }}" class="img img-fluid logo"><br>
            <p class="text-uppercase txt">inicio de sesion</p>
            <p>Completa los datos de acceso</p>
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="row mb-3">
                    <div class="form-group">
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="Correo electrónico *" required autocomplete="email" autofocus>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="form-group">
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Contraseña *" required autocomplete="current-password">
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="row mb-0">
                    <button type="submit" class="btn btn-primary block full-width m-b text-uppercase btnlogin">
                        {{ __('Login') }}
                    </button>
                    <a class="form-check-label" for="remember" href="{{ route('password.request') }}">
                        {{ __('¿Olvidaste tu contraseña?') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
