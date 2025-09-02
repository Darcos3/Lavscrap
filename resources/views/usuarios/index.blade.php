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
        <h2>Usuarios</h2>
        <ol class="breadcrumb">
            <li class="active"><i class="fa fa-list"></i> Administración de usuarios</li>
            <li></li>
        </ol>
    </div>
    <div class="col-lg-2">
      <button type="button" class="btn btn-info btn-xs btn-block crear" data-toggle="modal" data-target="#crearU">
       <i class="fa fa-plus"></i> Nuevo usuario
      </button>

      <div class="modal fade" id="crearU" tabindex="-1" role="dialog" aria-labelledby="crearU">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title text-uppercase text-info"><i class="fa fa-user-secret fa-3x"></i> crear usuario</h4>
              <button type="button" class="close text-danger" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form method="POST" action="{{ Route('usuarios.crear') }}" id="formUser">
              @csrf
              <div class="modal-body">
                <div class="row mb-3">
                  <div class="col-md-6">
                    <div class="form-group ">
                      <div class="input-group">
                        <div class="input-group-addon"><i class="fa fa-user-o"></i></div>
                        <input type="text" name="nombre" placeholder="Ingrese su nombre" id="nombre" class="form-control" id="form-control" required><br>
                      </div>
                      <span class="help help-1"></span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <div class="input-group">
                        <div class="input-group-addon"><i class="fa fa-envelope-o"></i></div>
                        <input type="email" name="correo" placeholder="Ingrese su correo electrónico" id="correo" class="form-control" id="form-control" required><br>
                      </div>
                      <span class="help help-2"></span>
                    </div>
                  </div>
                </div>
                <div class="row mb-4">
                  <div class="col-md-12">
                    <div class="form-group">
                      <div class="input-group">
                        <div class="input-group-addon"><i class="fa fa-user-secret"></i></div>
                        <select name="rol" id="rol" class="form-control" required>
                          <option value="">Seleccione un rol de usuario</option>
                          @foreach($roles as $r)
                            <option value="{{ $r->id }}">{{ $r->descripcion }}</option>
                          @endforeach
                        </select>
                      </div>
                      <span class="help help-3"></span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-danger text-uppercase" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-info btn-outline text-uppercase">crear usuario</button>
              </div>
            </form>
          </div>
        </div>
      </div>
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
            <li class="active">
                <a href="{{ Route('usuarios.index') }}"><i class="fa fa-list-ul"></i> Usuarios</a>
            </li>
            <li>
                <a href="{{ Route('roles.index') }}"><i class="fa fa-th-list"></i> Roles</a> 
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
  })

</script>

<script>
  $(document).ready(function() {
    $("#crear").click(function(){

      $("#nombre").change(function(){
        if( $("#nombre").val() === ''){
          $(".help-1").html('Por favor ingrese su nombre!');
        }
        else {
          $('.help-1').hide();
        }
      })

      $("#correo").change(function(){
        if( $("#correo").val() === ''){
          $(".help-2").html('Por favor ingrese su correo electrónico!');
        }
        else {
          $('.help-2').hide();
        }
      })

      $("#rol option:selected").change(function(){
        if( $("#rol option:selected").val() === ''){
          $(".help-3").html('Por seleccione un tipo de rol');
        }
        else {
          $('.help-3').hide();
        }
      })
      
      
    })
  });
</script>

<script>
  $(document).on( 'click', '.user-0', function (){
    let id = $(this).val();
    console.log(id)
    let ruta = "usuarios-status-1-"+id;

    $.ajax({
      url: ruta,  
      method: "GET",
      success: function (respuesta) {
        location.reload()
      },
      error: function (xhr, status, error) {
          console.error("❌ Error:", error);
      }
    });
  });
</script>

<script>
  $(document).on( 'click', '.user-1', function (){
    let id = $(this).val();
    let ruta = "usuarios-status-0-"+id;

    $.ajax({
      url: ruta,  
      method: "GET",
      success: function (respuesta) {
        location.reload()
      },
      error: function (xhr, status, error) {
          console.error("❌ Error:", error);
      }
    });
  });
</script>
@endsection