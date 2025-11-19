@extends('layouts.Principal')

@section('content')
    <div class="section-header">
        <h1>Reporte Generala</h1>
    </div>
    <div class="card card-primary">
        <div class="card-header">
            <h4>Filtrar por:</h4>
        </div>
        <div class="card-body">
            <div id="formReporte" class="row">
                <div class="form-group col-6 jj">
                    <label>Sede</label>
                    <select id="sede" data-size="5" data-live-search="true" name="sede" class="form-control">
                        <option value="0">Seleccione una...</option>
                        @if(count($sedes)>0)
                            @foreach($sedes as $sede)
                                <option value="{{ $sede->id }}">{{ $sede->nombre }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="form-group col-6 jj">
                    <label>Tipo de artículo</label>
                    <select id="elemento" data-size="5" data-live-search="true" name="sede" class="form-control">
                        <option value="0">Seleccione una...</option>
                        @if(count($tipoElementos)>0)
                            @foreach($tipoElementos as $tipoElemento)
                                <option value="{{ $tipoElemento->id }}">{{ $tipoElemento->nombre }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
            <div class="col-6 offset-3">
                <button id="buscar" type="button" class="btn btn-success btn-lg btn-block"><i class="fas fa-search"></i> Buscar</button>
            </div>
        </div>
    </div>
    <div id="aqui"></div>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.20/b-1.6.1/b-html5-1.6.1/datatables.min.css"/>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.20/b-1.6.1/b-html5-1.6.1/datatables.min.js"></script>
    <script>
        $(function () {
            $('#formReporte select').selectpicker();
        });
        $('#buscar').on('click', function () {
            let url = '{{ asset('') }}inventario/reporte/' + $('#sede').val() + '/' + $('#elemento').val() + '/get';
            $("#aqui").load(url);
        })
    </script>
@endsection
