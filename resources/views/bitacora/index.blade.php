@extends('layouts.master')
@section('icono', 'fa fa-file-o')
@section('title', 'Bitácora de cargas')

@section('styles')
<style>
  /* * { font-family: 'Roboto' !important } */
 .productos { width: 80px; height: 80px; border-radius: 10px; }
 .falabella, .falabella:hover, .falabella.active { background-color: #AAD63E; color: #fff; text-shadow: 1px 2px 3px #333; }
 .exito, .exito:hover, .exito.active { background-color: #eaea0e; color: #333;  font-weight: bolder; }
 .btn:hover { opacity: 0.8 !important; cursor: pointer;}
 .btn-link { border: 1px solid red !important; }
 #dt-search-0 { border-radius: 8px !important; border: 1px solid #999; }
</style>
@endsection

@section('content')
  <div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-10">
        <h2>Bitácora</h2>
        <ol class="breadcrumb">
            <li></li>
        </ol>
    </div>
    <div class="col-lg-2">

    </div>
  </div>

  <div class='tabs-container'>
    <div class="row g-4 mb-4">

      <div class="tab-content">

        <div class="table responsive tab-pane active" id='pr'>
          <table class="table table-bordered table-sm table-compact" style="width: 100%" id="items_exp">
            <thead>
              <th><i class="fa fa-sort-numeric-asc"></i> Id</th>
              <th><i class="fa fa-sort-numeric-asc"></i> Usuario</th>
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
@endsection

@section('scripts')
<script type="text/javascript">
  $(function () {
    function formatNumber(toFormat) {
      return toFormat.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    let table = $('#items_exp').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ Route('bitacoras.index') }}",
        method: 'get',
        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.2.2/i18n/es-MX.json',
        },
        columns: [
          {data: 'id', name: 'id', orderable: false, searchable: true},
          {data: 'usuario', name: 'usuario', orderable: false, searchable: true},
          {data: 'elemento', name: 'elemento', orderable: false, searchable: true},
          {data: 'accion', name: 'accion'},
          {data: 'descripcion', name: 'descripcion', orderable: false, searchable: true},
          {data: 'fecha', name: 'fecha'},
        ]
      })
      
    })

</script>
@endsection