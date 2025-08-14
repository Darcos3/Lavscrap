@extends('layouts.master')
@section('title', 'Productos')

@section('styles')
<style>
  /* * { font-family: 'Roboto' !important } */
 .productos { width: 80px; height: 80px; border-radius: 10px; }
 .falabella, .falabella:hover, .falabella.active { background-color: #AAD63E; color: #fff; text-shadow: 1px 2px 3px #333; }
 .exito, .exito:hover, .exito.active { background-color: #eaea0e; color: #333;  font-weight: bolder; }
 .btn:hover { opacity: 0.8 !important; cursor: pointer;}
</style>
@endsection

@section('content')

  @if( session('status') )
    <div class="alert alert-success">
      <strong>{{ session('status') }}</strong>
    </div>
  @endif

  <div class="alert alert-default" role="alert">
    <strong>Instrucciones:</strong><br>
    <p class="text-justify">Seleccione los elementos que desea exportar, luego seleccione el boton para continuar con el proceso.</p> 
    @section('actions')
      <br><br>
      {{-- <button class="btn btn-success btn-sm text-uppercase" id="exp" data-toggle="modal" data-target="#expModal">Exportar productos</button> --}}
    @endsection
  </div>

  <div class='tabs-container'>
    <div class="row g-4 mb-4">

      <ul class="nav nav-tabs">
          <li class="active">
              <a data-toggle="tab" href="#pr"><i class="fa fa-cubes"></i> Productos</a>
          </li>
          <li>
              <a data-toggle="tab" href="#ex"><i class="fa fa-cube"></i> Productos Seleccionados <span id='cant2'></span>
      <button class="btn btn-success btn-sm text-uppercase" id="exp" data-toggle="modal" data-target="#expModal">Exportar productos</button>
              </a> 
          </li>
      </ul>

      <div class="tab-content">

        <div class="table responsive tab-pane active" id='pr'>
          <table class="table table-bordered table-sm table-compact" style="width: 100%" id="items2">
            <thead>
              <th></th>
              <th>Referencia</th>
              <th>Id</th>
              <th>Nombre</th>  
              <th>Precio</th>  
              <th>Stock</th>  
              <th>Exportado</th>  
            </thead>  
          </table> 
        </div>

        <div class="table responsive tab-pane" id='ex'>
          <table class="table table-bordered table-sm table-compact" style="width: 100%" id="items3">
            <thead>
              <th>Referencia</th>
              <th>Id</th>
              <th>Nombre</th>  
              <th>Precio</th>  
              <th>Stock</th>  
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
            <button class="btn btn-success btn-sm mr-5 falabella" id="falabella" type='submit' name='falabella' value='falabella'>Falabella</button>
            <button class="btn btn-warning btn-sm ml-2 exito" id="extio" type='submit' name='exito' value='exito'>Exito</button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('scripts')

{{-- <script>
  @if( $prods == null)
    $(document).ready(function() {
      let a = 1;
      let total = 0;
      let datos0 = [];

      const options = {
        method: 'GET',
        headers: {
          accept: 'application/json',
          authorization: 'Basic ZmFjdHVyYWNpb25mZWxlY3Ryb3ZlbnRhc0BnbWFpbC5jb206MWNmYzNkYzdiY2FmM2M0NjYxMmQ='
        }
      };

      fetch('https://api.alegra.com/api/v1/items/?metadata=true', options)
      .then(res => {
        let rep = res.json();
        rep.then( tot => {
          total = tot.metadata.total;
          let pages = Math.round((total/30)-1);
          $.ajax({
            type: "get",
            url: "/get-alegra/?data="+total,
            dataType: "json",
            success: function (response) {
              console.log(response)
            }
          });
        })
      })
      .catch(err => { console.error(err); });
    });
  @endif 
</script> --}}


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
            url: '//cdn.datatables.net/plug-ins/2.2.2/i18n/es-MX.json',
        },
        columns: [
          {
            data: 'id',
            render: function(data, type, row, meta){
              return "<input type='checkbox' name='producto[]' class='producto' value='"+data+"' id='"+data+"'>";
            }
          },
         //{ 
           //data: 'image',
           //render: function(data, type, row, meta){
            //if( data == null ){
               //return '<img src="{{ asset('img/void.png') }}" class="img fluid rounded" style="width: 50px; height: 50px;">'
             //}
             //else {
               //return `<img src="${data}" class="img fluid rounded" style="width: 50px; height: 50px;">`
             //}
           //}
         //},
          {data: 'seller_sku', name: 'seller_sku'},
          {data: 'product_id', name: 'product_id', orderable: false, searchable: true},
          {data: 'name', name: 'name'},
          {
            data: 'price', 
            render: function(data, type, row, meta){
              return '$ '+formatNumber(Math.round(data));
            }
          },
          {data: 'stock', name: 'stock'},
          {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
      })
      
    })
    
    let arr = []
    let data = [];
    let table = $('#items3 > tbody');
    $('#exp').removeClass('btn-success');

    $(document).on( 'click', '.producto', function (){
        id = $(this).val();
        arr.push(id);
        $('#productos').empty();
        $('#productos').val(JSON.stringify(arr));

        if( arr.length > 0){
          $('#cant').text(arr.length);
          $('#cant2').text(arr.length);
          $('#exp').addClass('btn-success');

          $.ajax({
            type: "get",
            url: "/save-productos/?data="+id,
            dataType: "json",
            success: function (response) {
              let prodselec = [];
              response.forEach(elem => {
                if( data.length > 0 ) { table.empty() }
                const e = elem[0];
                prodselec.push(e);
              });

              let html = '';
              {{-- table.empty() --}}

              prodselec.forEach(e => { // 0
                $(e.id).hide();
                html = '<tr><td>'+e.id+'</td><td>'+e.seller_sku+'</td><td>'+e.name+'</td><td>$ '+Math.round(e.price)+'</td><td>'+e.stock+'</td></tr>';
                data.push(html);
              }); // -0
              table.html(data);
            }
          });
        }
        else {
          $('#exp').addClass('btn-success');
        }
    });

    
      

</script>


@endsection