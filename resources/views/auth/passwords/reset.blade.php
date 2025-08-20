@extends('layouts.app')

@section('content')
<div class="middle-box text-center loginscreen  animated fadeInDown">
    <div>
        <img src="{{ asset('img/logo.png') }}" class="img img-fluid logo"><br>
        <p class="text-uppercase txt">recuperar contraseña</p>
        <p>Completa el formulario, se enviará un correo electrónico a la dirección ingresada</p>
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <div class="card-header">{{ __('Reset Password') }}</div>

            <div class="card-body">
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="row mb-3">
                    <div class="form-group">
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Correo electrónico *" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="form-group">
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Contraseña *" required autocomplete="new-password">
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="form-group">
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" placeholder="Confirme la contraseña *" required autocomplete="new-password">
                    </div>
                </div>

                <div class="row mb-0">
                    <button type="submit" class="btn btn-primary btn-block btnlogin">
                        {{ __('Reset Password') }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
