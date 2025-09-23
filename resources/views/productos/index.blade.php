@extends('layouts.master')
@section('icono', 'fa fa-cubes')
@section('title', 'Productos')

@section('styles')
<style>
  /* * { font-family: 'Roboto' !important } */
 .productos { width: 80px; height: 80px; border-radius: 10px; }
 .falabella, .falabella:hover, .falabella.active { background-color: #AAD63E; color: #fff; text-shadow: 1px 2px 3px #333; }
 .exito, .exito:hover, .exito.active { background-color: #eaea0e; color: #333;  font-weight: bolder; }
 .btn:hover { opacity: 0.8 !important; cursor: pointer;}
 .btn-link { border: 1px solid red !important; }
 #dt-search-0 { border-radius: 8px !important; border: 1px solid #999; }
 .alert-success { color: #3c763d; background-color: #dff0d8; border-color: #d6e9c6; margin-top: 90px; margin-left: 30px; margin-right: 30px; }
 .instrucciones { margin-left: 30px; margin-right: 30px; margin-top: 0px; margin-bottom: 0px !important }
 .col-md-12 { margin-bottom: 10px; }
</style>
@endsection

@section('content')
  <div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-12">
        <h2><i class="fa fa-cloud-download"></i> Productos importados de Alegra</h2>
        <ol class="breadcrumb">
            <li>
            </li>
        </ol>
    </div>
    <div class="row">
      @if( session('status') )
        <div class="alert alert-success">
          <strong>{{ session('status') }}</strong>
        </div>
      @endif
    </div>

    <div class="row">
      <div class="alert alert-info instrucciones" role="alert">
        <strong>Instrucciones:</strong><br>
        <p class="text-justify">Seleccione los elementos que desea exportar, luego seleccione el boton para continuar con el proceso.</p> 
      @section('actions')
        <br><br>
      @endsection
    </div>
    </div>
  </div>
  
  <div class='tabs-container'>
    <div class="row g-4 mb-4">
      <div class="tab-content">
        <ul class="nav nav-tabs">
          <li class="active">
              <a data-toggle="tab" href="#pr"><i class="fa fa-cubes"></i> Productos</a>
          </li>
          <li>
              <a data-toggle="tab" href="#ex"><i class="fa fa-cube"></i> Productos Seleccionados <span id='cant2'></span>
                <button class="btn btn-info btn-outline btn-xs text-uppercase" id="exp" data-toggle="modal" data-target="#expModal">Exportar productos</button>
                <button class="btn btn-danger btn-outline btn-xs text-uppercase" id="eli" data-toggle="modal" data-target="#eliModal">Quitar productos</button>
              </a> 
          </li>
        </ul>

        <div class="table responsive tab-pane active" id='pr'>
          <table class="table table-bordered table-sm table-compact" style="width: 100%" id="items2">
            <thead>
              <th></th>
              <th><i class="fa fa-sort-numeric-asc"></i> Imagen</th>
              <th><i class="fa fa-sort-numeric-asc"></i> Id</th>
              <th><i class="fa fa-dot-circle-o"></i> Referencia</th>
              <th><i class="fa fa-barcode"></i> Código de Barras</th>
              <th><i class="fa fa-list"></i> Nombre</th>  
              <th><i class="fa fa-usd"></i> Precio</th>  
              <th><i class="fa fa-cubes"></i> Stock</th>  
              <th><i class="fa fa-cloud-upload"></i> Exportado</th>  
            </thead>  

            <tfoot>
              <th></th>
              <th><i class="fa fa-sort-numeric-asc"></i> Imagen</th>
              <th><i class="fa fa-sort-numeric-asc"></i> Id</th>
              <th><i class="fa fa-dot-circle-o"></i> Referencia</th>
              <th><i class="fa fa-barcode"></i> Código de Barras</th>
              <th><i class="fa fa-list"></i> Nombre</th>  
              <th><i class="fa fa-usd"></i> Precio</th>  
              <th><i class="fa fa-cubes"></i> Stock</th>  
              <th><i class="fa fa-cloud-upload"></i> Exportado</th>  
            </tfoot>  
          </table> 
        </div>

        <div class="table responsive tab-pane" id='ex'>
          <table class="table table-bordered table-sm table-compact" style="width: 100%" id="items3">
            <thead>
              <th><i class="fa fa-sort-numeric-asc"></i> Imagen</th>
              <th><i class="fa fa-sort-numeric-asc"></i> Id</th>
              <th><i class="fa fa-dot-circle-o"></i> Referencia</th>
              <th><i class="fa fa-barcode"></i> Código de Barras</th>
              <th><i class="fa fa-list"></i> Nombre</th>  
              <th><i class="fa fa-usd"></i> Precio</th>  
              <th><i class="fa fa-cubes"></i> Stock</th> 
            </thead>
            <tbody></tbodY>  
          </table> 
        </div>

      </div>
    </div>
  </div>

  <div class="modal fade" tabindex="-1" role="dialog" id="expModal">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Exportar productos</h4>
        </div>
        <div class="modal-body">
          Usted ha seleccionado los siguientes <span id="cant"></span> productos, para continuar seleccione la plataforma a la cual necesita exportar los productos.
        </div>
        <div class='modal-footer text-right'>
          <form method='post' action='{{ route("exportar") }}'>
            @csrf
            <input type='hidden' name='productos' id='productos'>
            <div class="row mb-5">
              <div class="col-md-12">
                <select name="tipo" id="tipo" class="form-control">
                  <option value="">Seleccione un tipo de exportación</option>
                  <option value="1">Precios</option>
                  <option value="2">Stock</option>
                  <option value="3">Solo crear producto</option>
                </select>
              </div>
            </div>
            <div class="row mb-5">
              <div class="col-md-12">
                <div class="row">
                  <div class="col-md-6">
                    <button class="btn btn-success btn-sm btn-block mr-5 falabella" id="falabella" type='submit' name='falabella' value='falabella'>Falabella</button>
                  </div>
                  <div class="col-md-6">
                    <button class="btn btn-warning btn-sm btn-block ml-2 exito" id="extio" type='submit' name='exito' value='exito'>Exito</button>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" tabindex="-1" role="dialog" id="eliModal">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Borrar productos seleccionados</h4>
        </div>
        <div class="modal-body">
          ¿Está seguro que quiere quitar la selección de <span id="cant"></span> productos?
        </div>
        <div class='modal-footer text-right'>
          <form method='post' action='{{ route("exportar") }}'>
            @csrf
            <input type='hidden' name='productos' id='productos'>
            <button type="button" onclick="location.href='/productos'" class="btn btn-success btn-sm mr-5">Aceptar</button>
          </form>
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
    
    let table = $('#items2').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('productos.index') }}",
        method: 'get',
        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.2.2/i18n/es-MX.json',
        },
        columns: [
          {
            data: 'id',
            render: function(data, type, row, meta){
              return "<input type='checkbox' name='producto[]' class='producto' value='"+data+"' id='"+data+"'>";
            }
          },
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
    
    let arr = []
    let data = [];
    let table = $('#items3 > tbody');
    $('#exp').hide();
    $('#eli').hide();

    $(document).on( 'click', '.producto', function (){
        id = $(this).val();
        arr.push(id);
        $('#productos').empty();
        $('#productos').val(JSON.stringify(arr));

        if( arr.length > 0){
          $('#cant').text(arr.length);
          $('#cant2').text(arr.length);
          $('#exp').show('slow');
          $('#eli').show('slow');

          $.ajax({
            type: "get",
            url: "/save-productos/?data="+id,
            dataType: "json",
            success: function (response) {
              let prodselec = [];
              response.forEach(elem => {
                if( data.length > 0 ) { table.empty() }
                const e = elem[0];
                $('#'+e.id).hide();
                prodselec.push(e);
              });

              let html = '';
              let unidad = null;

              prodselec.forEach(e => { // 0
                let precio = Math.round(e.price);
                if(e.stock < 2){
                  unidad = ' Unidad';
                }
                else {
                  unidad = " Unidades";
                }

                if( e.image == null ){
                  imagen = "img/void.png";
                }
                else {
                  imagen = e.image;
                }

                precio = precio.toLocaleString('es-CO', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
                html = '<tr><td><img src='+imagen+' class="img img-responsive round" style="width: 60px; height: 60px"></td><td>'+e.id+'</td><td>'+e.seller_sku+'</td><td>'+e.codigo_barras+'</td><td>'+e.name+'</td><td>$ '+precio+'</td><td>'+e.stock+unidad+'</td></tr>';
                data.push(html);
              }); // -0
              table.html(data);
            }

            

          });
        }
        else {
          $('#exp').show('slow');
          $('#eli').show('slow');
        }
        
    });
</script>
@endsection