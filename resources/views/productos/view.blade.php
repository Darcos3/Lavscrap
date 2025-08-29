@extends('layouts.master')
@section('icono', 'fa fa-cube')
@section('title', 'Ver Producto')

@section('styles')
<style>
 .image-imitation{ padding: 0px !important; }
  .falabella, .falabella:hover, .falabella.active { background-color: #AAD63E; color: #fff !important; text-shadow: 1px 2px 3px #333; }
 .exito, .exito:hover, .exito.active { background-color: #eaea0e; color: #333 !important;  font-weight: bolder; }
 .btn:hover { opacity: 0.8 !important; cursor: pointer;}
 .btn-link { border: 1px solid red !important; }

</style>
@endsection

@section('content')
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-10">
        <h2>Detalle del Producto</h2>
        <ol class="breadcrumb">
            <li>
                <a href="{{$backUrl = url()->previous()}}" title="Regresar a Productos"><i class="fa fa-arrow-left animated infinite animated-bounce"></i> Productos</a>
            </li>
            <li class="active">
                <strong>Detalle</strong>
            </li>
        </ol>
    </div>
    <div class="col-lg-2">

    </div>
</div>

<div class="wrapper wrapper-content animated fadeInRight">

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox product-detail">
                <div class="ibox-content">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="product-images">
                                <div>
                                    <div class="image-imitation">
                                        @if($producto->image == null) 
                                        <img src="{{ asset('img/void.png') }}" class="img img-responsive round">
                                        @else
                                        <img src="{{ $producto->image }}" class="img img-responsive round">
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <h2 class="font-bold m-b-xs">
                                {{ $producto->name }}
                            </h2>
                            <div class="m-t-md">
                                <h2 class="product-main-price">$ {{ number_format($producto->price, 2) }}</h2>
                            </div>
                            <hr>

                            <h4>Descripción del Producto</h4>

                            <div class="text-muted">
                                <p>{{ $producto->description }}</p>
                            </div>
                            <p class="small m-t-md">
                                <dt>Especificaciones</dt>
                                <dd><i class="fa fa-sort-numeric-asc"></i> Id Producto Sistema: {{ $producto->id }}</dd>
                                <dd><i class="fa fa-bullseye"></i> Id Producto: {{ $producto->product_id }}</dd>
                                <dd><i class="fa fa-dot-circle-o"></i> Seller Sku: {{ $producto->seller_sku }}</dd>
                                <dd><i class="fa fa-barcode"></i> Codigo de Barras: {{ $producto->codigo_barras }}</dd>
                                <dd><i class="fa fa-file-o"></i> Condicion: {{ $producto->condition }}</dd>
                                <dd><i class="fa fa-external-link"></i> Tipo: {{ $producto->shipment_type }}</dd>
                                <dd><i class="fa fa-list"></i> Categorias: {{ $producto->category }}</dd>
                            </p>
                            <hr>

                            <div>
                                <div class="btn-group">
                                    <button @if($producto->statusE == 0) class="btn btn-warning btn-outline btn-sm" title="Exportar {{$producto->name}}" @else class="btn btn-warning btn-sm" @endif ><i class="fa fa-exclamation"></i> @if($producto->statusE == 0)Exportar @else Exportado @endif a Exito</button>
                                    <button @if($producto->statusF == 0) class="btn btn-success btn-outline btn-sm" title="Exportar {{$producto->name}}" @else class="btn btn-success btn-sm" @endif ><i class="fa fa-th"></i> @if($producto->statusF == 0) Exportar @else Exportado @endif a Falabella</button>
                                </div>
                            </div>



                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')

@endsection