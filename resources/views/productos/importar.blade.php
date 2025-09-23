@extends('layouts.master')
@section('icono', 'fa fa-cloud-download')
@section('title', 'Importar Productos')

@section('styles')
    <style>
        .title { color: #EB4D0F; font-weight: 100 !important; font-size: 2em }
        .lead { font-weight: 100 !important; color: #999; font-size: 1.8em; }
        .lead-subtitle { font-weight: 100 !important; color: #999; font-size: 1.4em; }
        .progress-bar { background-color: #EB4D0F; }
        .progress { border: 0.1em solid #ddd;  }
        .icon { color: #EB4D0F; margin-bottom: 40px; margin-top: 50px;}
        .import { height: 70vh;}
        body { overflow: hidden; }
    </style>
@endsection

@section('content')
    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2>Importar Productos</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="{{$backUrl = url()->previous()}}" title="Regresar a Productos"><i class="fa fa-arrow-left animated infinite animated-bounce"></i> Productos</a>
                </li>
                <li class="active">
                    <strong>Detalle</strong>
                </li>
            </ol>
        </div>
    </div>

    <div class="row mt-5 text-center white-bg import">
        <i class="fa fa-cloud-download fa-5x animated bounce infinite icon"></i><br>
        <div class='tabs-container '>
            <div class="col-md-6 col-md-offset-3">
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
                        // console.log(response)
                    }
                });
            })
        })
        .catch(err => { console.error(err); });
        
        setInterval(consulta, 1000);

        function consulta(){
            $.ajax({
                type: "get",
                url: "/count-productos",
                dataType: "json",
                success: function (response) {
                    if( response <= total ){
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