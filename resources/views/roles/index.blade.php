@extends('layouts.master')
@section('icono', 'fa fa-users')
@section('title', 'Roles')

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
  .crear { margin-top: 40px !important;  }
  .lbl { color: #333; }
  .help { color: red; font-style: italic; font-weight: 100 !important; }
  input, select { border-radius: 0px 8px 8px 0px !important; border: 1px solid rgb(35, 198, 200) !important; color: #333  }
  .input-group-addon { background-color: rgb(35, 198, 200); color: #fff; border: 1px solid rgb(35, 198, 200); }
</style>
@endsection

@section('content')
  <div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-10">
        <h2>Roles</h2>
        <ol class="breadcrumb">
            <li>
                <a href="{{ Route('usuarios.index') }}" title="Regresar a Usuarios"><i class="fa fa-arrow-left mr-5"></i>Usuarios</a>
            </li>
            <li class="active"><i class="fa fa-th-list"></i> Administración de roles</li>
        </ol>
    </div>
    <div class="col-lg-2">
        
    </div>
  </div>
  <div class="row">
    @if( session('status') )
      <div class="alert alert-success">
        <strong>{{ session('status') }}</strong>
      </div>
    @endif
  </div>

  <div class='tabs-container'>
    <div class="row g-4 mb-4">
      <div class="tab-content">
        <ul class="nav nav-tabs">
            <li>
                <a href="{{ Route('usuarios.index') }}"><i class="fa fa-list-ul"></i> Usuarios</a>
            </li>
            <li class="active">
                <a  href="{{ Route('roles.index') }}"><i class="fa fa-th-list"></i> Roles</a> 
            </li>
        </ul>

        <div class="col-md-12 white-bg">
            <table class="table table-bordered table-sm table-compact" style="width: 100%" id="roles">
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
    let table = $('#roles').DataTable({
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
        {data: 'status', name: 'status'}
      ]
    })
  })

</script>
@endsection