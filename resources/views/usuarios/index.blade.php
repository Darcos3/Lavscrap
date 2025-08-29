@extends('layouts.master')
@section('icono', 'fa fa-users')
@section('title', 'Usuarios')

@section('styles')
<style>
  /* * { font-family: 'Roboto' !important } */
 .productos { width: 80px; height: 80px; border-radius: 10px; }
 .falabella, .falabella:hover, .falabella.active { background-color: #AAD63E; color: #fff; text-shadow: 1px 2px 3px #333; }
 .exito, .exito:hover, .exito.active { background-color: #eaea0e; color: #333;  font-weight: bolder; }
 .btn:hover { opacity: 0.8 !important; cursor: pointer;}
 .btn-link { border: 1px solid red !important; }
 #dt-search-0 { border-radius: 8px !important; border: 1px solid #999; }
 #dt-search-1 { border-radius: 8px !important; border: 1px solid #999; }

</style>
@endsection

@section('content')
  <div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-10">
        <h2>Usuarios</h2>
        <ol class="breadcrumb">
            <li>Administración de usuarios & Roles</li>
        </ol>
    </div>
  </div>

  <div class='tabs-container'>
    <div class="row g-4 mb-4">

      <div class="tab-content">
        <ul class="nav nav-tabs">
            <li class="active">
                <a data-toggle="tab" href="#pr"><i class="fa fa-list-ul"></i> Usuarios</a>
            </li>
            <li>
                <a data-toggle="tab" href="#roles" id="rol"><i class="fa fa-th-list"></i> Roles</a> 
            </li>
        </ul>

        <div class="table responsive tab-pane active" id='pr'>
          <table class="table table-bordered table-sm table-compact" style="width: 100%" id="us">
            <thead>
              <th><i class="fa fa-sort-numeric-asc"></i> Id</th>
              <th><i class="fa fa-id-badge"></i> Usuario</th>
              <th><i class="fa fa-envelope-o"></i> Email</th>
              <th><i class="fa fa-calendar"></i> Fecha Creado</th>
              <th><i class="fa fa-info"></i> Rol</th>
              <th><i class="fa fa-star-o"></i> Status</th>
              <th><i class="fa fa-eye"></i> Accion</th> 
            </thead>  

            <tfoot>
              <th><i class="fa fa-sort-numeric-asc"></i> Id</th>
              <th><i class="fa fa-id-badge"></i> Usuario</th>
              <th><i class="fa fa-envelope-o"></i> Email</th>
              <th><i class="fa fa-calendar"></i> Fecha Creado</th>
              <th><i class="fa fa-info"></i> Rol</th>
              <th><i class="fa fa-star-o"></i> Status</th>
              <th><i class="fa fa-eye"></i> Accion</th>    
            </tfoot>  
          </table> 
        </div>

        <div class="table responsive tab-pane" id='roles'>
          <table class="table table-bordered table-sm table-compact" style="width: 100%" id="roles_">
            <thead>
              <th><i class="fa fa-sort-numeric-asc"></i> Id</th>
              <th><i class="fa fa-list"></i> Nombre</th>
              <th><i class="fa fa-th-list"></i> Status</th>
            </thead>  

            <tfoot>
             <th><i class="fa fa-sort-numeric-asc"></i> Id</th>
              <th><i class="fa fa-list"></i> Nombre</th>
              <th><i class="fa fa-th-list"></i> Status</th>    
            </tfoot>  
          </table> 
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

    let table = $('#us').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ Route('usuarios.index') }}",
        method: 'get',
        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.2.2/i18n/es-MX.json',
        },
        columns: [
          {data: 'id', name: 'id', orderable: false, searchable: true},
          {data: 'usuario', name: 'usuario', orderable: false, searchable: true},
          {data: 'email', name: 'email', orderable: false, searchable: true},
          {data: 'fecha', name: 'fecha', orderable: false, searchable: true},
          {data: 'rol', name: 'rol'},
          {data: 'status', name: 'status'},
          {data: 'action', name: 'action'},
        ]
      }, 
    )
    

    let table2 = $('#roles_').DataTable({
      processing: true,
      serverSide: true,
      ajax: "{{ Route('roles.index') }}",
      method: 'get',
      language: {
          url: 'https://cdn.datatables.net/plug-ins/2.2.2/i18n/es-MX.json',
      },
      columns: [
        {data: 'id', name: 'id', orderable: false, searchable: true},
        {data: 'descripcion', name: 'descripcion', orderable: false, searchable: true},
        {data: 'status', name: 'status'},
      ]
    })
  })

</script>
@endsection