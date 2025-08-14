@extends('layouts.app')

@section('content')
    <img class="logo img-responsive img-rounded" src='{{ asset('img/logo.webp') }}'><br><br>
    <p>Por favor ingrese sus datos de acceso al sistema</p>

    <form class="m-t" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <input type="email" class="form-control" name='email' placeholder="Username" required>
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <div class="form-group mt-3">
            <input type="password" class="form-control" name='password' placeholder="***************" required>
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        
        <button type="submit" class="btn btn-warning block full-width text-uppercase login">iniciar sesion</button>
    </form>
@endsection
