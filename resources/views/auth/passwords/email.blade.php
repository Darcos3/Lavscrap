@extends('layouts.app')
@section('styles')
<style>
    body { background-image: url(../img/bg.jpg); background-size: cover; overflow: hidden; background-color: transparent !important; }
    .txt { font-size: 15px; font-weight: 100 !important; }
</style>
@endsection
@section('content')
<div class="middle-box text-center loginscreen  animated fadeInDown">
    <div>
        <img src="{{ asset('img/logo.png') }}" class="img img-fluid logo"><br>
        <p class="text-uppercase txt">recuperar contraseña</p>
        <p>Completa el formulario, se enviará un correo electrónico a la dirección ingresada</p>

        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="row mb-3">
                    <div class="form-group">
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Correo electrónico *" value="{{ old('email') }}" required autocomplete="email" autofocus>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="row mb-4">
                    <button type="submit" class="btn btn-primary btn-block text-uppercase btnlogin">
                        {{ __('Recuperar contraseña') }}
                    </button>

                    <a class="btn btn-dark text-uppercase" href="/">
                        {{ __('Regresar al inicio') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
