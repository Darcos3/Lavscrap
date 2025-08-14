@extends('layouts.master')
@section('title', 'Configuracion')

@section('content')
<div class="">
    <div class="container-lg px-4">
      @if(session('status'))
      <div class="alert alert-success" role="alert">
        Se ha guardado exitosamente la configuracion de <strong class="text-uppercase">{{ session('status') }}</strong>
      </div>
      @endif

      <div class='tabs-container'>
        <div class="row g-4 mb-4">

          <ul class="nav nav-tabs" id="myTab" role="tablist">
              <li class="nav-item active">
                  <a id="alegra-tab" data-toggle="tab" href="#alegra"><i class="fa fa-list"></i> Alegra</a>
              </li>
              <li class="nav-item">
                  <a id='exito-tab' data-toggle="tab" href="#falabella"><i class="fa fa-th"></i> Falabella</a>
              </li>
              <li class="nav-item">
                  <a id='exito-tab' data-toggle="tab" href="#exito"><i class="fa fa-exclamation"></i> Exito</a>
              </li>
          </ul>
  
          <div class="tab-content">
            <div  role="tabpanel" class="tab-pane active" id="alegra">
              <h4>Configuración de API Alegra</h4><br>
              <form method="post" action="@if( $config == null ) {{ Route('configuracion.store') }} @else {{ Route('configuracion.update', $config->id) }} @endif">
                @csrf
                @if($config != null) @method('PATCH') @endif
  
                <div class="form-group mb-4">
                  <label for="">Url Base</label>
                  <input type="text" name="base_url" id="base_url" class="form-control" readonly value='https://api.alegra.com/api/v1/items' required>
                </div>
  
                <div class="form-group mb-4">
                  <label for="">Usuario</label>
                  <input type="text" name="usuario" id="usuario" class="form-control" required @if( $config != null )value="{{ $config->user }}" @endif>
                </div>
  
                <div class="form-group mb-4">
                  <label for="">Password</label>
                  <input type="text" name="password" id="password" class="form-control" required @if( $config != null ) value="{{ $config->password }}" @endif>
                </div>
  
                <input type="hidden" name="tipo" value="alegra">
  
                <div class="form-group mb-4 d-grid gap-2">
                  <button class="btn btn-info btn-block text-uppercase text-white" type="submit">Guardar configuracion</button>
                </div>
  
              </form>
            </div>
  
            <div role="tabpanel" class="tab-pane fade" id="falabella">
              <h4>Configuración de API Falabella</h4><br>
              <form method="post" action="@if( $fala == null ) {{ Route('configuracion.store') }} @else {{ Route('configuracion.update', $fala->id) }} @endif">
                @csrf 
                @if($fala != null) @method('PATCH') @endif
  
                <div class="form-group mb-4">
                  <label for="">Url Base</label>
                  <input type="text" name="base_url" id="base_url" class="form-control" readonly value='https://sellercenter-api.falabella.com' required>
                </div>
  
                <div class="form-group mb-4">
                  <label for="">Usuario</label>
                  <input type="text" name="usuario" id="usuario" class="form-control" required @if( $fala != null ) value="{{ $fala->user }}" @endif>
                </div>
  
                <div class="form-group mb-4">
                  <label for="">Password</label>
                  <input type="text" name="password" id="password" class="form-control" required @if( $fala != null ) value="{{ $fala->password }}" @endif>
                </div>
  
                <div class="form-group mb-4">
                  <label for="">Api Key</label>
                  <input type="text" name="api_key" id="api_key" class="form-control" required @if( $fala != null ) value="{{ $fala->api_key }}" @endif>
                </div>
  
                <input type="hidden" name="tipo" value="falabella">
  
                <div class="form-group mb-4 d-grid gap-2">
                  <button class="btn btn-info btn-block text-uppercase text-white" type="submit">Guardar configuracion</button>
                </div>
  
              </form>
            </div>
            
            <div role="tabpanel" class="tab-pane fade" id="exito">
              <h4>Configuración de API Exito</h4><br>
              <form method="post" action="@if( $exito == null ) {{ Route('configuracion.store') }} @else {{ Route('configuracion.update', $exito->id) }} @endif">
                @csrf 
                @if($exito != null) @method('PATCH') @endif
  
                <div class="form-group mb-4">
                  <label for="">Url Base</label>
                  <input type="text" name="base_url" id="base_url" class="form-control" readonly value='https://akaxxado2l.execute-api.us-east-1.amazonaws.com/products-massive-pdn' required>
                </div>
  
                <div class="form-group mb-4">
                  <label for="">Usuario</label>
                  <input type="text" name="usuario" id="usuario" class="form-control" required @if( $exito != null ) value="{{ $exito->user }}" @endif>
                </div>
  
                <div class="form-group mb-4">
                  <label for="">Password</label>
                  <input type="text" name="password" id="password" class="form-control" required @if( $exito != null ) value="{{ $exito->password }}" @endif>
                </div>
  
                <div class="form-group mb-4">
                  <label for="">Secret Key</label>
                  <input type="text" name="api_key" id="api_key" class="form-control" required @if( $exito != null ) value="{{ $exito->api_key }}" @endif>
                </div>
  
                <div class="form-group mb-4">
                  <label for="">Client Id</label>
                  <input type="text" name="client_secret" id="client_secret" class="form-control" required @if( $exito != null ) value="{{ $exito->client_secret }}" @endif>
                </div>
                
                <input type="hidden" name="tipo" value="exito">
  
                <div class="form-group mb-4 d-grid gap-2">
                  <button class="btn btn-info btn-block text-uppercase text-white" type="submit">Guardar configuracion</button>
                </div>
  
              </form>
            </div>
          </div>
  
        </div>
      </div>

    </div>
  </div>
@endsection