@extends('layouts.master')
@section('icono', 'fa fa-cloud-upload')
@section('title', 'Productos Exportados Exito')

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
        <h2>Exportaciones</h2>
        <ol class="breadcrumb">
            <li>
                <i class="fa fa-cubes"></i> 
                <a href="{{ Route('productos.index') }}" title="Regresar a Productos"><i class="fa fa-arrow-left mr-5"></i> Productos</a>
            </li>
            <li class="active">
                <strong><i class="fa fa-exclamation mr-5"></i> Exito</strong>
            </li>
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
              <th><i class="fa fa-sort-numeric-asc"></i> Imagen</th>
              <th><i class="fa fa-sort-numeric-asc"></i> Id</th>
              <th><i class="fa fa-dot-circle-o"></i> Referencia</th>
              <th><i class="fa fa-barcode"></i> Código de Barras</th>
              <th><i class="fa fa-list"></i> Nombre</th>  
              <th><i class="fa fa-usd"></i> Precio</th>  
              <th><i class="fa fa-cubes"></i> Stock</th>  
              <th><i class="fa fa-cloud-upload"></i> Acción</th>  
            </thead>  

            <tfoot>
              <th><i class="fa fa-sort-numeric-asc"></i> Imagen</th>
              <th><i class="fa fa-sort-numeric-asc"></i> Id</th>
              <th><i class="fa fa-dot-circle-o"></i> Referencia</th>
              <th><i class="fa fa-barcode"></i> Código de Barras</th>
              <th><i class="fa fa-list"></i> Nombre</th>  
              <th><i class="fa fa-usd"></i> Precio</th>  
              <th><i class="fa fa-cubes"></i> Stock</th>  
              <th><i class="fa fa-cloud-upload"></i> Acción</th>  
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

    // let t = $("#t").val();
    let t = new URLSearchParams(window.location.search).get('t');

    let table = $('#items_exp').DataTable({
        processing: true,
        serverSide: true,
        ajax: "/statusE",
        method: 'get',
        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.2.2/i18n/es-MX.json',
        },
        columns: [
          { 
            data: 'image',
            render: function(data, type, row, meta){
                return "<img src='"+data+"' class='img img-responsive round' style='width: 50px; height: 50px'>";
            }
          },
          {data: 'id', name: 'id', orderable: false, searchable: true},
          {data: 'seller_sku', name: 'seller_sku'},
          {data: 'codigo_barras', name: 'codigo_barras', orderable: false, searchable: true},
          {data: 'name', name: 'name'},
          {
            data: 'price', 
            render: function(data, type, row, meta){
              return '$ '+formatNumber(Math.round(data));
            }
          },
          { 
           data: 'stock',
           render: function(data, type, row, meta){
              if(data < 2){
                return data +" Unidad"
              }
              else {
                return data +" Unidades"
              }
           }
         },
        {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
      })
      
    })

</script>
@endsection