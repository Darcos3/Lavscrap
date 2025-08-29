@extends('layouts.master')
@section('icono', 'fa fa-users')
@section('title', 'Detalle del usuario')

@section('styles')
<style>
  /* * { font-family: 'Roboto' !important } */
 .productos { width: 80px; height: 80px; border-radius: 10px; }
 .falabella, .falabella:hover, .falabella.active { background-color: #AAD63E; color: #fff; text-shadow: 1px 2px 3px #333; }
 .exito, .exito:hover, .exito.active { background-color: #eaea0e; color: #333;  font-weight: bolder; }
 .btn:hover { opacity: 0.8 !important; cursor: pointer;}
 .btn-link { border: 1px solid red !important; }
 #dt-search-0 { border-radius: 8px !important; border: 1px solid #999; }
 .bg-white { background-color: #fff; padding-top: 20px; border-radius: 8px; }
</style>
@endsection

@section('content')
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-10">
        <h2>Usuarios</h2>
        <ol class="breadcrumb">
            <li>
                <a href="{{ Route('usuarios.index') }}">Usuarios</a>
            </li>
            <li class="active">
                <strong>Detalle del usuario</strong>
            </li>
        </ol>
    </div>
    <div class="col-lg-2">

    </div>
</div>

<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row m-b-lg m-t-lg">
        <div class="col-md-4">
            <div class="profile-image text-center">
                @if($usuario->rol == 1) <span class='text-info'><i class='fa fa-user-secret fa-5x'></i></span>
                @elseif($usuario->rol == 2)<span class='text-success'><i class='fa fa-user fa-5x'></i></span>
                @elseif($usuario->rol == 3)<span class='text-warning'><i class='fa fa-user-o fa-5x'></i></span>
                @endif
                <h3 class="text-info text-uppercasse">{{ $rol->descripcion }}</h3>
            </div>
            <div class="profile-info">
                <div class="">
                    <div>
                        <h2 class="no-margins">
                            {{ $usuario->name }}
                        </h2>
                        <h4>{{ $usuario->email }}</h4>
                        <p>
                            {{ $rol->status }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <small><i class="fa fa-calendar fa-2x"></i> Usuario creado en</small>
            <h2 class="no-margins">{{ $fecha }} </h2>
        </div>
        <div class="col-md-4">
            <small><i class="fa fa-calendar-check-o fa-2x"></i> Última actualización</small>
            <h2 class="no-margins">{{ $fecha_updated }} </h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 bg-white">
            <h4>Cambios Realizados</h4>
            <div class="row">
                <div class="table responsive tab-pane active" id='pr'>
                <table class="table table-bordered table-sm table-compact" style="width: 100%" id="bitacora">
                    <thead>
                    <th><i class="fa fa-sort-numeric-asc"></i> Id</th>
                    <th><i class="fa fa-sort-numeric-asc"></i> Elemento</th>
                    <th><i class="fa fa-dot-circle-o"></i> Accion</th>
                    <th><i class="fa fa-barcode"></i> Descripción</th>
                    <th><i class="fa fa-list"></i> Fecha</th>  
                    </thead>  

                    <tfoot>
                    <th><i class="fa fa-sort-numeric-asc"></i> Id</th>
                    <th><i class="fa fa-sort-numeric-asc"></i> Elemento</th>
                    <th><i class="fa fa-dot-circle-o"></i> Accion</th>
                    <th><i class="fa fa-barcode"></i> Descripción</th>
                    <th><i class="fa fa-list"></i> Fecha</th>    
                    </tfoot>  
                </table> 
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script type="text/javascript">
  $(function () {
    function formatNumber(toFormat) {
      return toFormat.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
    let usuario = "<?php echo $usuario->id; ?>";

    console.log(usuario)
    let table = $('#bitacora').DataTable({
        processing: true,
        serverSide: true,
        ajax: "/usuario-bitacora-"+usuario,
        method: 'get',
        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.2.2/i18n/es-MX.json',
        },
        columns: [
          {data: 'id', name: 'id', orderable: false, searchable: true},
          {data: 'elemento', name: 'elemento', orderable: false, searchable: true},
          {data: 'accion', name: 'accion'},
          {data: 'descripcion', name: 'descripcion', orderable: false, searchable: true},
          {data: 'created_at', name: 'created_at'},
        ]
      })
      
    })

</script>
@endsection