@extends('layouts.master')
@section('title', 'Importar Productos')

@section('styles')
    <style>
        .container { background: #fff; padding: 50px; height: 60vh; margin-left: 0 auto; margin-right: 0 auto; }
        .title { color: #EB4D0F; font-weight: 100 !important; font-size: 1.5em }
        .lead { font-weight: 100 !important; color: #999 }
        .lead-subtitle { font-weight: 100 !important; color: #999; font-size: 1em; }
        .progress-bar { background-color: #EB4D0F; }
        .progress { border: 0.1em solid #ddd;  }
    </style>
@endsection

@section('content')
    <div class='tabs-container '>
        <div class="row g-4 mt-5 text-center container">
            <div class="col-md-offset-3 col-md-6">
                <div class="progress">
                    <div class="progress-bar progress-bar-striped active" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: 75%">
                        <span class="sr-only">75% Complete</span>
                    </div>
                </div>
                <p class="title text-uppercase">importando productos | <span id="prods"></span></p>
                <p class="lead">Por favor espere un momento, se están importando los producos desde Alegra.</p>
                <p class="lead-subtitle">Mas tarde podrá exportar cualquiera de estos productos a la plataforma de Éxito y Falabella.<br>
                    Los productos serán cargados según la plataforma seleccionada, preste atención puede que algunos se muestren
                    solo si se adjuntan valores anexos como imágenes o dimensiones.
                </p>
            </div>
        </div>
    </div>

@endsection
@section('scripts')
<script>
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
</script>
<script> 
    $(document).ready(function(){
        setInterval(consulta, 1000);

        function consulta(){
            $.ajax({
                type: "get",
                url: "/count-productos",
                dataType: "json",
                success: function (response) {
                    if( response <= 8600 ){
                        $("#prods").text(JSON.parse(response));
                    }
                    else {
                        location.href = '/productos';
                    }
                }
            });
        }
    })
    
</script>
@endsection