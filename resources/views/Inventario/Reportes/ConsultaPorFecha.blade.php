@extends('layouts.Principal')

@section('content')
    <div class="section-header">
        <h1>Reporte por fecha</h1>
    </div>
    <div class="card card-primary">
        <div class="card-header">
            <h4>Buscar por fecha de creación:</h4>
        </div>
        <div class="card-body">
            <div id="formReporte" class="row">
                <div class="form-group col-6">
                    <label>Fecha inicial</label>
                    <input type="date" name="FechaIni" id="FechaIni" class="form-control">
                </div>
                <div class="form-group col-6">
                    <label>Fecha final</label>
                    <input type="date" name="FechaFin" id="FechaFin" class="form-control">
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
            let url = '{{ asset('') }}inventario/reporte/fecha/' + $('#FechaIni').val() + '/' + $('#FechaFin').val() + '/get';
            $("#aqui").load(url);
        })
    </script>
@endsection
